$(document).ready(function () {
    $('.select2').each(function () {
        var dropdownParent = $(this).parents(".modal-content");
        if ($(this).parents(".modal-content").length > 0) {
            $(this).select2({dropdownParent: dropdownParent});
        } else {
            $(this).select2();
        }
    });

    const draftForm = document.querySelector('#modal_add_node form');
    const parentSelect = $('#draft-parent').select2({
        placeholder: 'Pilih simpul induk',
        dropdownParent: $('#modal_add_node .modal-content'),
        width: '100%'
    });
    const addButton = $('.btn-add-node');
    const endpoint = base_url.replace(/\/$/, '') + '/sakip/draft';
    let draftNodes = [];
    var chart, loadVersion = 0;
    var showIndicators = true;
    let fullTree = [];
    function visibleTree() {
        if (showIndicators) return fullTree;
        const byId = new Map(fullTree.map(n => [n.id, n]));
        return fullTree.filter(n => n.kategori !== 'INDIKATOR' || !n.parentId).map(n => {
            let parent = byId.get(n.parentId);
            while (parent?.kategori === 'INDIKATOR' && parent.parentId) parent = byId.get(parent.parentId);
            return {...n, parentId: parent?.id ?? null};
        });
    }
    $(".btn-indicators").click(function () {
        showIndicators = !showIndicators;
        $(this).attr("aria-pressed", String(showIndicators))
            .text(showIndicators ? "Indikator: On" : "Indikator: Off");
        if (chart) chart.data(visibleTree()).render().fit();
    });

    function reloadTree() {
        initTree($("#formFilter [name='id_renstra']").val(), $("#formFilter [name='id_unit']").val());
    }

    function refreshToken(xhr) {
        const token = xhr.getResponseHeader('X-Draft-CSRF-Hash');
        if (token) $('#draft-token').prop('defaultValue', token).val(token);
    }

    const indicatorList = $('#draft-indicators');
    function numberIndicators() {
        indicatorList.children().each(function (i) {
            const label = 'Indikator ' + (i + 1);
            $(this).find('textarea').attr({'aria-label': label, placeholder: label});
            $(this).find('button').attr('aria-label', 'Hapus ' + label);
        });
    }
    function addIndicator(value) {
        const row = $('<div style="display:flex;gap:8px;margin-bottom:8px;align-items:center">').appendTo(indicatorList);
        const field = $('<textarea rows="2" class="form-control">').val(value).appendTo(row);
        $('<button type="button" class="btn btn-sm btn-danger">Hapus</button>').appendTo(row).on('click', function () {
            if (indicatorList.children().length === 1) field.val('').focus();
            else row.remove();
            numberIndicators();
        });
        return field;
    }
    $('#add-indicator').on('click', function () {
        addIndicator('').focus();
        numberIndicators();
    });
    function openDraft(existing, parentId) {
        draftForm.reset();
        indicatorList.empty();
        const lines = (existing?.indikator || '').split(/\r\n?|\n/).filter(line => line.trim());
        (lines.length ? lines : ['']).forEach(addIndicator);
        numberIndicators();
        draftForm.elements.id_unit.value = $("#formFilter [name='id_unit']").val();
        draftForm.elements.id_renstra.value = $("#formFilter [name='id_renstra']").val();
        $('#modal_add_node .modal-title').text(existing ? 'Edit Simpul Pohon Kinerja' : 'Tambah Simpul Pohon Kinerja');
        if (existing) {
            draftForm.elements.id_draft_renstra.value = existing.id_draft_renstra;
            draftForm.elements.uraian.value = existing.uraian ?? '';
            parentId = existing.id_parent || '0';
        }

        const isRoot = !draftNodes.length || (existing && parentId === '0');
        const byId = new Map(draftNodes.map(node => [String(node.id_draft_renstra), node]));
        parentSelect.empty().append(new Option('', ''));
        if (isRoot) {
            parentSelect.append(new Option('Tanpa induk · Simpul utama', '0'));
            parentId = '0';
        }
        for (const node of draftNodes) {
            const nodeId = String(node.id_draft_renstra);
            const seen = new Set();
            let ancestor = nodeId;
            while (byId.has(ancestor) && !seen.has(ancestor)) {
                seen.add(ancestor);
                ancestor = String(byId.get(ancestor).id_parent);
            }
            if (existing && seen.has(String(existing.id_draft_renstra))) continue;
            const label = [node.nomor_urut, node.kategori === 'INDIKATOR' ? 'Indikator' : '', node.uraian].filter(Boolean).join(' · ');
            parentSelect.append(new Option(label, nodeId));
        }
        if (existing && parentId !== '0' && !byId.has(String(parentId))) {
            parentSelect.append(new Option('Induk lama · Tidak tersedia di pohon ini', parentId));
        }
        if (!existing && !parentId && draftNodes.length === 1) {
            parentId = draftNodes[0].id_draft_renstra;
        }
        parentSelect.off('change.draftOrder').on('change.draftOrder', function () {
            const selected = this.value;
            let number = '';
            if (existing && selected === String(existing.id_parent || '0')) {
                number = existing.nomor_urut;
            } else if (selected === '0') {
                number = '1';
            } else if (selected) {
                const parent = byId.get(selected);
                if (parent) {
                    const siblings = draftNodes.filter(node => String(node.parent_tampilan) === selected);
                    number = parent.nomor_urut + '.' + (siblings.length + 1);
                }
            }
            document.getElementById('draft-order').value = number;
        });
        parentSelect.val(parentId || '').trigger('change');
        $('#modal_add_node').modal('show');
    }

    function escapeHtml(value) { return $("<div/>").text(value == null ? "" : value).html(); }
    function initTree(id_renstra, id_unit){
        var version = ++loadVersion;
        draftNodes = [];
        addButton.prop('disabled', true);
        chart = null;
        $("#div-sakip").empty();
        $("#tree-status").attr("class","alert alert-info").text("Memuat pohon kinerja...").show();
        if (!id_renstra || !id_unit) {
            $("#tree-status").text("Pilih periode dan perangkat daerah.");
            return;
        }
        d3.json(endpoint + '/tree_cascading?' + new URLSearchParams({id_renstra:id_renstra,id_unit:id_unit}))
            .then(function (dataFlattened) {
                if (version !== loadVersion) return;
                if (!Array.isArray(dataFlattened)) throw new Error("Respons data tidak valid.");
                draftNodes = dataFlattened.slice();
                addButton.prop('disabled', false);
                index = 0;
                compact = 1;
                if (!dataFlattened.length) {
                    $("#tree-status").text("Belum ada simpul. Klik Tambah untuk membuat simpul utama.");
                    return;
                }
                $("#tree-status").hide();
                dataFlattened.forEach(function(d){
                    d.id = String(d.id_draft_renstra);
                    d.parentId = d.parent_tampilan == null ? null : String(d.parent_tampilan);
                    d.name = d.uraian;
                });
                var roots = dataFlattened.filter(function(d){return d.parentId === null;});
                if (roots.length > 1) {
                    var rootId = "__tree_root__";
                    roots.forEach(function(d){d.parentId=rootId;});
                    dataFlattened.unshift({id:rootId,parentId:null,uraian:$("#formFilter [name='id_unit'] option:selected").text().trim(),nomor_urut:"Pohon Kinerja",id_unit:id_unit,_source:"synthetic"});
                }
                fullTree = dataFlattened;
                chart = new d3.OrgChart()
                    .container('#div-sakip')
                    .data(visibleTree())
                    .initialZoom(0.5)
                    .childrenMargin(function (d) {return 40;})
                    .compactMarginBetween(function (d) {return 15;})
                    .compactMarginPair(function (d) {return 80;})
                    .layout("top")
                    .compact(false)
                    .buttonContent(({ node, state }) => {
                        return `<div style="color:#222;border-radius:5px;padding:3px;font-size:14px;margin:auto auto;background-color:#EEE;border: 1px solid #CCC"> <span style="font-size:9px">${
                            node.children
                                ? `<i class="fa fa-angle-up"></i>`
                                : `<i class="fa fa-angle-down"></i>`
                        }</span> ${node.data._directSubordinates}  </div>`;
                    })
                    .nodeHeight(function (d) {
                        if(showIndicators && d.data.indikator) return 375;
                        else return 175;
                    })
                    .nodeWidth(function (d) {return 300;})
                    .nodeContent(function (d, i, arr, state) {
                        const isIndicator = d.data.kategori === 'INDIKATOR';
                        var indikator = `<div style="height:190px;margin-top:10px;padding:5px;background-color:#e9fdff;border:1px solid #cdcdcd;border-radius:5px;overflow:auto;">
                            ${d.data.indikator ? '• ' + escapeHtml(d.data.indikator).replace(/(?:\r\n|\r|\n)/g, '<br>• ') : ''}
                        </div>`;

                        return `<div style="background-color:transparent;margin-left:1px;height:${d.height}px;border-radius:4px;overflow:visible;">
                            <div class="card-main" style="height:175px;padding-top:0px;background-color:${isIndicator ? '#e0f7f3' : 'white'};position:relative;">
                                <div style="background-color:${isIndicator ? '#0f766e' : '#5e5e5e'};height:10px;width:${d.width - 2}px;border-radius:1px"></div>
                                <div style="padding:20px; text-align:center;">
                                   <div style="line-height: 1.5">${d.data.id_unit != id_unit ? escapeHtml(d.data.unit) : ""}</div>
                                   <div style="color:#404040;font-size:16px;margin-top:4px">${d.data.kategori === 'INDIKATOR' ? 'Indikator · ' : ''}${escapeHtml(d.data.nomor_urut)} </div>
                                   <div style="color:${isIndicator ? '#134e4a' : '#111672'};font-size:16px;font-weight:bold"> ${escapeHtml(d.data.uraian)} </div>
                                </div>
                                
                                <div class="text-center" style="display:${d.data._source ? 'none' : 'block'};position: absolute; margin-left:auto; margin-right:auto; bottom: -10px; left: 0; right: 0;">
                                   <button class="btn btn-xs btn-warning btn-edit" data-id="${d.id}"><i class="fa fa-pencil"></i></button>
                                   <button class="btn btn-xs btn-info btn-add" data-id="${d.id}"><i class="fa fa-plus"></i></button>
                               </div>
                                <button class="btn btn-xs btn-circle btn-danger btn-delete" data-id="${d.id}" style="display:${d.data._source ? 'none' : 'block'};position: absolute; right: -10px; top: -15px;"><i class="fa fa-close"></i></button>
                            </div>
                            ${showIndicators && d.data.indikator ? indikator : ""}
                        </div>`;
                    })
                    .onNodeClick(function (d){
                        chart.clearHighlighting();
                        chart.setExpanded(d, true);
                        chart.setCentered(d).setUpToTheRootHighlighted(d).render();
                        var data =  chart.data().find(function (item) {return item.id === d});
                    })
                    .nodeUpdate(function (d) {;
                        d3.select(this).select('.card-main')
                            .style('border', function (d) { return d.data._highlighted || d.data._upToTheRootHighlighted ? '5px solid #152785' : 'none' });
                        d3.select(this).select('.btn-add').on('click', function (e) {
                            var id = d3.select(this).attr("data-id");
                            var data =  chart.data().find(function (item) {return item.id === id});

                            openDraft(null, data.id_draft_renstra);
                        });
                        d3.select(this).select('.btn-edit').on('click', function (e) {
                            var id = d3.select(this).attr("data-id");
                            var data =  chart.data().find(function (item) {return item.id === id});

                            openDraft(data);
                        });
                        d3.select(this).select('.btn-delete').on('click', function (e) {
                            var id = d3.select(this).attr("data-id");
                            var data =  chart.data().find(function (item) {return item.id === id});
                            swal({
                                title: "Hapus Item",
                                text: "Anda yakin akan menghapus Indikator Kinerja  - '"+data.uraian+"' ini ?",
                                type: "warning",
                                showDenyButton: true,
                                showCancelButton: true,
                                cancelButtonText: "Batal",
                                confirmButtonText: "Hapus",
                                closeOnConfirm: true,
                            }).then(function (willSend) {
                                if (willSend) {
                                    $.ajax({
                                        url: endpoint + '/delete',
                                        data: {id: data.id, [draftForm.querySelector('#draft-token').name]: $('#draft-token').val()},
                                        type: "post",
                                        success: function (response) {
                                            if (response.status === "ok") {
                                                reloadTree();
                                                $.toast({
                                                    heading: 'Success',
                                                    text: response.message,
                                                    showHideTransition: 'slide',
                                                    icon: 'success',
                                                    loaderBg: '#f96868',
                                                    position: 'top-right'
                                                });
                                                $("#modal_add_node").modal('hide');
                                            } else {
                                                $.toast({
                                                    heading: 'Danger',
                                                    text: response.message,
                                                    showHideTransition: 'slide',
                                                    icon: 'error',
                                                    loaderBg: '#f2a654',
                                                    position: 'top-right'
                                                })
                                            }
                                        },
                                        error: function () {
                                            $.toast({heading: 'Gagal', text: 'Simpul gagal dihapus. Muat ulang jika sesi sudah berakhir.', icon: 'error'});
                                        },
                                        complete: refreshToken
                                    });
                                }
                            });
                        });
                    })
                    .render();
                if(dataFlattened.length <= 40) chart.expandAll();
                chart.fit();
            }).catch(function(error){ if(version === loadVersion) $("#tree-status").attr("class","alert alert-danger").text("Pohon kinerja gagal dimuat: " + error.message).show(); });
    }

    //action chart
    var index = 0;
    var compact = 1;
    $(".btn-expand").click(function (){
        if(chart){
            chart.expandAll().fit();
        }
    });
    $(".btn-collapse").click(function (){
        if(chart){
            chart.collapseAll().fit();
        }
    });
    $(".btn-compact").click(function (){
        if(chart){
            chart.compact(!!(compact++%2)).render().fit();
        }
    })
    $(".btn-swap").click(function (){
        if(chart){
            chart.layout(["right","bottom","top","left"][index++%4]).render().fit();
        }
    });
    $(".btn-export-image").click(function (){
        if(chart){
            chart.exportImg({full:true})
        }
    });

    //form draft
    addButton.on('click', function () { openDraft(null); });
    $("#formFilter [name='id_renstra'], #formFilter [name='id_unit']").on('change', reloadTree);
    reloadTree();
    $("#modal_add_node form").submit(function (e){
        e.preventDefault();
        draftForm.elements.indikator.value = indicatorList.find('textarea').get()
            .map(field => field.value.trim()).filter(Boolean).join('\n');
        var btn = $("#modal_add_node form button");
        btn.prop("disabled",true);
        $.ajax({
            url: endpoint + '/save',
            data: $("#modal_add_node form").serialize(),
            type: "post",
            success: function(response){
                if (response.status === "ok") {
                    reloadTree();
                    $.toast({
                        heading: 'Success',
                        text: response.message,
                        showHideTransition: 'slide',
                        icon: 'success',
                        loaderBg: '#f96868',
                        position: 'top-right'
                    });
                    $("#modal_add_node").modal('hide');
                }
                else {
                    $.toast({
                        heading: 'Danger',
                        text: response.message,
                        showHideTransition: 'slide',
                        icon: 'error',
                        loaderBg: '#f2a654',
                        position: 'top-right'
                    })
                }
            },
            error: function () {
                $.toast({heading: 'Gagal', text: 'Simpul gagal disimpan. Muat ulang jika sesi sudah berakhir.', icon: 'error'});
            },
            complete: function(xhr){
                refreshToken(xhr);
                btn.prop("disabled",false);
            }
        })
    });
});
