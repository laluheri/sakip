$(document).ready(function () {
    $('.select2').each(function () {
        var dropdownParent = $(this).parents(".modal-content");
        if ($(this).parents(".modal-content").length > 0) {
            $(this).select2({dropdownParent: dropdownParent});
        } else {
            $(this).select2();
        }
    });

    var periodeMulai = $("#periode_mulai").val();
    var periodeSelesai = $("#periode_selesai").val();
    var periodeCurrent = $("#periode_current").val();
    var semesterCurrent = $("#semester_current").val();
    var currentTahun = periodeCurrent;

    var semester = JSON.parse($("#semester").text());
    $("#semester").remove();

    $('#modalFormRenstra').on('hidden.bs.modal', function (e) {
        $("#modalFormRenstra form")[0].reset();
        $('#modalFormRenstra form [name="id_detail_renstra"]').val("");
        $('#modalFormRenstra form [name="id_kinerja_renstra[]"]').val("");
        $('#modalFormRenstra form [name="id_parent"]').val("");
        $('#modalFormRenstra form [name="id_semester"]').val("");
        $('#modalFormRenstra form [name="tahun"]').val("");
        $("#modalFormRenstra .modal-title").html("Tambah Target");
    });
    $('#modalFormRenstra form').submit(function (e) {
        e.preventDefault();
        var formData = new FormData($('#modalFormRenstra form')[0]);
        $("#modalFormRenstra button").prop("disabled", true);
        $.ajax({
            url: base_url + "/sakip/capaian/savetargettahunan",
            type: "post",
            processData: false,
            contentType: false,
            data: formData,
            success: function (response) {
                if(response.status === 'ok') {
                    $.toast({
                        heading: 'Success',
                        text: response.message,
                        showHideTransition: 'slide',
                        icon: 'success',
                        loaderBg: '#f96868',
                        position: 'top-right'
                    })
                }else{
                    $.toast({
                        heading: 'Danger',
                        text: response.message,
                        showHideTransition: 'slide',
                        icon: 'error',
                        loaderBg: '#f2a654',
                        position: 'top-right'
                    })
                }
                $("#modalFormRenstra").modal("hide");
                tabsakip(currentTahun);
            },
            complete: function () {
                $("#modalFormRenstra button").prop("disabled", false);
            }
        })
    });

    $(".nav-tabs-tahun li").click(function (e){
        e.preventDefault();
        //$(this).tab('show');
        var tahun = $(this).data("tahun");
        currentTahun = tahun;
        tabsakip(tahun);
    });


    var dTable = {};
    for(var i=periodeMulai; i<=periodeSelesai; i++){
        dTable[i] = {};
    }
    tabsakip(currentTahun);
    formindikator =  function(obj){
        console.log(obj);
        if($("#id_unit").val()==null) $("#id_unit").val($("#id_tmp_unit").val());
        $('#modalFormRenstra [name="target_renstra[5]"]').attr('readonly',false);
        $(".target-pr").hide();
        $(".target-sk").hide();
        for (var key in obj) {
            try {
                $('#modalFormRenstra .lbl-'+key).html(obj[key]);
                $('#modalFormRenstra [name="'+key+'"]').val(obj[key]);
            } catch (err) {
            }
        }
        $("#modalFormRenstra [name='id_unit']").val($("#id_unit").val());
        $(".target-pr").show();
        $(".target-sk").hide();
        /*if(obj.kategori=='IP'){
            $(".target-pr").show();
            $(".target-sk").hide();
        }else{
            $('#modalFormRenstra [name="target_renstra[5]"]').attr('readonly',true);
            $(".target-pr").show();
            $(".target-sk").show();
        }*/

        if(obj.kinerja) {
            obj.kinerja.forEach(function (item) {
                semester.forEach(function (itemSemester, indexSemester) {
                    if (item.id_semester == itemSemester.id_semester) {
                        var target = item.target_renstra;
                        var realisasi = item.realisasi_renstra;
                        $('#modalFormRenstra form [name="id_kinerja_renstra[' + itemSemester.id_semester + ']"]').val(item.id_kinerja_renstra);
                        $('#modalFormRenstra form [name="target_renstra[' + itemSemester.id_semester + ']"]').val(item.target_renstra);
                    }
                });
                if(item.id_semester==null || item.id_semester==''){
                    $('#modalFormRenstra form [name="id_kinerja_renstra[5]"]').val(item.id_kinerja_renstra);
                    $('#modalFormRenstra form [name="target_renstra[5]"]').val(item.target_renstra);
                    $('#modalFormRenstra form [name="rumus_hitung_pembilang"]').val(item.rumus_hitung_pembilang);
                    $('#modalFormRenstra form [name="rumus_hitung_penyebut"]').val(item.rumus_hitung_penyebut);
                    $('#modalFormRenstra form [name="nilai_penyebut"]').val(item.nilai_penyebut);
                    $('#modalFormRenstra form [name="nilai_pembilang"]').val(item.nilai_pembilang);
                }
            });
        }
    }

    hitungTargetTahun = function(){
        var total_target =0;
        semester.forEach(function (itemSemester, indexSemester) {
            total_target += parseFloat($("#modalFormRenstra [name='target_renstra["+itemSemester.id_semester+"]']").val());
        })
        $("#modalFormRenstra [name='target_renstra[5]']").val(total_target);
    }

    recursivedata = function(id_parent, urut, data,tahun,semester,misi){
        console.log(semester);
        var t= '';
        var i=0, n=0,x=0;
        var kode_urut ='';
        $.each(data, function (key, value) {
            x++;
            if(id_parent == value.id_parent){
                var btnact ='',  infrpjmd='';
                var d = JSON.stringify(value).replace(/'/g, "\`");
                var h = "<input type='hidden' value='" + d + "'/>";

                var unitpj = "";
                if(value.id_rpjmd) infrpjmd += '<span class="badge badge-default">RPJMD</span>';
                if(value.unit_pj) {
                    var unit_list = value.unit_pj.split("----");
                    var separator =', ';
                    var j=0;
                    unit_list.forEach(function (item) {
                        j++;
                        var unit = item.split("#");
                        unitpj += unit[1];
                        if(j < unit_list.length) unitpj += separator;
                    });
                }
                var target_anggaran='-', realisasi_anggaran='-',target_renstra='-',realisasi_renstra='-';
                if (value.is_indikator == 1) {
                    n++;
                    var urut_ik='';
                    /*if(value.urut_ik) urut_ik = value.urut_ik;
                    else urut_ik = (value.kode_urut_kategori?value.kode_urut_kategori:"");*/
                    urut_ik = (value.kode_urut_kategori ? value.kode_urut_kategori : "");
                    kode_urut = '<b><span class="text-black"> ' + urut + '#' + urut_ik + '.'+n+'</span></b>';
                    var kurut=urut + '#' + urut_ik;
                    if (value.is_aktif_renstra == 1) {
                        if (value.kategori != 'IK' && value.kategori != 'IT') btnact += "<button class='btn btn-icon btn-default text-danger btn-edit' data-kode_urut='" + kurut + "' data-id='" + value.id_detail_renstra + "' data-urut='" + n + "' data-tahun='" + tahun + "' data-id_semester='" + semester + "' data-toggle='tooltip' title='Edit Capaian'><i class='fa fa-edit'></i></button>";
                        var uraian = ' <a href="#" class=\'btn-edit text-black\' data-kode_urut="' + kurut + '" data-id="' + value.id_detail_renstra + '" data-urut="' + n + '"  data-tahun="' + tahun + '" data-id_semester="' + semester + '"><span style="border-bottom:dashed 1px #999999">' + value.uraian + '</span></a>';
                    }else  var uraian =  value.uraian;

                } else {
                    i++;
                    //kode_urut = urut + '.' + i;
                    kode_urut = urut + '.' + value.urut;
                    target_renstra = ''; realisasi_renstra='';
                    var uraian =  value.uraian;
                    var bgcolor = '';
                }

                if(value.kategori!='MS') {
                    t += '<tr style="background-color: ' + value.bg_color + '" class="text-black">' +
                        '<td>' + kode_urut + '. </td>' +
                        '<td><span class="text-xs text-primary text-bold"><i>' + value.uraian_kategori + '.</i></span>' +
                        '</br>' + uraian + ' ' + infrpjmd + h + '</td>' +
                        '<td align="left">' + btnact + '</td>';
                    if (value.kinerja) {
                        value.kinerja.forEach(function (item) {
                            if (item.tahun == tahun && (item.id_semester=='' || item.id_semester==null)) {
                                target_renstra = parseFloat(item.target_renstra).toFixed(2);
                            }
                        })
                    }

                    t += '<td align="center" class="' + bgcolor + '">' + (value.is_indikator == 1 ? target_renstra : "") + '</td>';
                    semester.forEach(function (itemSemester, indexSemester) {
                        target_renstra='-',realisasi_renstra='-';
                        if (value.kinerja) {
                            value.kinerja.forEach(function (item) {
                                if (item.tahun == tahun && itemSemester.id_semester==item.id_semester) {
                                    target_renstra = parseFloat(item.target_renstra).toFixed(2);
                                    realisasi_renstra = (item.realisasi_renstra == null ? '-' : item.realisasi_renstra);
                                }
                            });
                        }
                        //t += '<td align="center" class="' + bgcolor + '">' + target_renstra + '</td>';
                    })
                    t += '</tr>';
                }
                t += recursivedata(value.id_detail_renstra,kode_urut,data,tahun,semester);
            }
        });
        return t;
    }

    function tabsakip (tahun) {
        $(".btn-add").prop('disabled',true);
        $(".btn-edit").prop('disabled',true);
        $(".btn-edit-visi").prop('disabled',true);
        $(".btn-delete").prop('disabled',true);
        $(".btn-add-indikator").prop('disabled',true);
        $(".btn-edit-indikator").prop('disabled',true);
        $("body").loading('start');
        $('#table'+tahun).html("");
        if($("#id_unit").val()){
            $("[name='id_unit']").val($("#id_unit").val());
        }
        if ($.fn.DataTable.isDataTable("table.display")) $("table.display").DataTable().destroy();
        var url = base_url + "/sakip/capaian/grid";
        var param = {
            "id_renstra":$("#id_tmp_renstra").val(),
            "id_unit":$("#id_unit").val(), "id_daerah":$("#id_daerah").val(),"kategori_unit":$("#kategori_unit").val(),
            "with_parent":1,"with_periode":1,"with_ik":1,'with_semester':1,
            'id_pemda':$("#id_pemda").val(), 'tahun':tahun
        };

        var req = $.post(url, param).done(function (data, status, xhr) {
            var locked = xhr.getResponseHeader('X-Perencanaan-Locked') === '1';
            var approved = xhr.getResponseHeader('X-Perencanaan-Status') === 'disetujui';
            var notice = $('#annual-lock-notice');
            notice.prop('hidden', !locked).toggleClass('alert-success', approved).toggleClass('alert-info', !approved);
            notice.find('i').toggleClass('fa-check-circle', approved).toggleClass('fa-clock-o', !approved);
            notice.find('span').text(approved ? 'Rencana Tahunan telah divalidasi.' : 'Rencana Tahunan menunggu validasi.');
            $('#table'+tahun).data('annual-locked', locked);
            $("body").loading('stop');
            var t = '<table class="table table-condensed table-responsive" id="tableMisi'+tahun+'" width="100%">' +
                '<thead><tr><th rowspan="2">Kode</th>' +
                '<th rowspan="2">Uraian</th>' +
                '<th rowspan="2">&nbsp;</th>';
            t += '<th colspan="5">Target ' + tahun + '</th></tr>' +
                '<tr><th>Tahun '+tahun+'</th>';
            /*semester.forEach(function (itemSemester, indexSemester) {
                t += '<th align="center">TW '+itemSemester.id_semester+'</th>';
            });*/
            t +='</tr></thead><tbody>';
            var n = 0,flag=[],misi=[];;
            if(data.length > 0) {
                for(var i = 0; i < data.length; i++){
                    if(data[i].kategori=='TJ' && data[i].id_rpjmd!=null && data[i].id_rpjmd!='') {
                        if (flag[data[i].id_parent]) continue;
                        flag[data[i].id_parent] = true;
                        misi.push(data[i].id_parent);
                    }
                }
                $.each(data, function (key, value) {
                    if (value.id_parent == 0) {
                        t += recursivedata(value.id_detail_renstra, value.urut, data,tahun,semester,misi);
                    }
                });
            }

            t += '</tbody></table>';
            $('#table'+tahun).html(t);

            if (dTable[tahun]== null) {
                dTable[tahun].draw();
                return;
            }


            $(".btn-add").prop('disabled',true);
            $(".btn-edit").prop('disabled',true);
            $(".btn-edit-visi").prop('disabled',true);
            $(".btn-delete").prop('disabled',true);
            $(".btn-add-indikator").prop('disabled',true);
            $(".btn-edit-indikator").prop('disabled',true);

            if($("#idtmpset").val()==1 && !locked){
                $(".btn-add").prop('disabled',false);
                $(".btn-edit").prop('disabled',false);
                $(".btn-edit-visi").prop('disabled',false);
                $(".btn-delete").prop('disabled',false);
                $(".btn-add-indikator").prop('disabled',false);
                $(".btn-edit-indikator").prop('disabled',false);
            }

            dTable[tahun] = $('#tableMisi'+tahun).DataTable({
                // dom: 'fl<"header">rtip',
                // responsive: true,
                dom: "<'row'<'col-sm-6'l><'col-sm-6'f>><'table-responsive'tr><'row'<'col-sm-5'i><'col-sm-7'p>>",
                pageLength: 50,
                "order": [],
                "columnDefs": [ {
                    "targets"  : 'no-sort',
                    "orderable": false,
                }],
                "footerCallback": function (row, data, start, end, display) {
                }
            });
            $(document).on("click", ".btn-edit", function () {
                if ($('#table'+$(this).data('tahun')).data('annual-locked')) return false;
                var tr = $(this).parents("tr").hasClass("child") ? $(this).parents("tr").prev(): $(this).parents("tr");
                // var aData = oTable.row(tr).data();
                var d = $(this).closest('tr').find('input[type="hidden"]').val();
                var obj = JSON.parse(d);

                formindikator(obj);

                $('#modalFormRenstra .lbl-kode_urut').html($(this).data('kode_urut'));
                $("#modalFormRenstra [name='id_unit']").val($("#id_unit").val());
                $('#modalFormRenstra [name="kode_urut"]').val($(this).data('kode_urut'));
                $('#modalFormRenstra [name="urut"]').val($(this).data('urut'));
                $('#modalFormRenstra [name="tahun"]').val($(this).data('tahun'));
                $('#modalFormRenstra .lbl-judul').html('Edit Target '+ obj.kategori);
                $('#modalFormRenstra .lbl-tahun').html($(this).data('tahun'));

                $("#modalFormRenstra").modal("show");
            });
           // enablerenstra();
        });

    }

    var param = {
        kategori :'VS',
        id_unit:$("#id_pemda").val(),
        id_daerah:$("#id_daerah").val()
    }

    renstraaktif(param);

    $("#id_unit").on('change',function(){

        tabsakip(currentTahun);
        //dTable[currentTahun][currentSemester].ajax.reload();
    });
    $("#id_daerah").on('change',function(){
        tabsakip(currentTahun);
        //dTable[currentTahun][currentSemester].ajax.reload();
    })

});
