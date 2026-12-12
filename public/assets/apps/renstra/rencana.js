$(document).ready(function () {
    $('.summernote').summernote({
        dialogsInBody: true,
        height: 100
    });
    var periodeMulai = $("#periode_mulai").val();
    var periodeSelesai = $("#periode_selesai").val();
    $('.select2').each(function () {
        var dropdownParent = $(this).parents(".modal-content");
        if ($(this).parents(".modal-content").length > 0) {
            $(this).select2({dropdownParent: dropdownParent});
        } else {
            $(this).select2();
        }
    });

    $('#modalFormRenstra').on('hidden.bs.modal', function (e) {
        $("#modalFormRenstra form")[0].reset();
        $("#modalFormRenstra form [name='id_detail_renstra']").val("");
        $('#modalFormRenstra form [name="id_unit"]').val($("#id_unit").val());
        $('#modalFormRenstra form [name="id_daerah"]').val($("#id_daerah").val());
        $('#modalFormRenstra form [name="kategori"]').val($("#kategori").val());
        $("#modalFormRenstra form [name='id_unit_pj[]']").val("");
        $("#modalFormRenstra form [name='penanggung_jawab[]']").val("");
        $("#modalFormRenstra .modal-title").html("Tambah");
    });
    $('#modalFormRenstraKinerja').on('hidden.bs.modal', function (e) {
        $("#modalFormRenstraKinerja form")[0].reset();
        $('#modalFormRenstraKinerja form [name="id_unit"]').val($("#id_unit").val());
        $('#modalFormRenstraKinerja form [name="id_daerah"]').val($("#id_daerah").val());
        $('#modalFormRenstraKinerja form [name="kategori"]').val($("#kategori_indikator").val());
        $("#modalFormRenstraKinerja form [name='id_parent']").val("");
        $("#modalFormRenstraKinerja form [name='id_ik']").val("");
        $("#modalFormRenstraKinerja form [name='id_unit_pj[]']").val("");
        $("#modalFormRenstraKinerja form [name='penanggung_jawab[]']").val("");
        $("#modalFormRenstraKinerja form [name='id_detail_renstra']").val("");
        $("#modalFormRenstraKinerja form [name='id_kinerja_renstra']").val("");
        $('.summernote[name="cara_pengukuran"]').summernote('code', '');
        $("#modalFormRenstraKinerja .modal-title").html("Tambah Indikator dan Target per Tahun");
    });
    $("#btn-tambah").click(function () {
        $("#modalFormRenstra").modal("show");
    });
    $("#modalFormRenstra [name='id_parent']").change(function (){
        var id_parent = $(this).val();
        /*$("#modalFormRenstra [name='id_ik'] option").prop('disabled', true);
        $("#modalFormRenstra [name='id_ik'] option[data-sasaran='"+id_parent+"']").prop('disabled', false);

        $("#modalFormRenstra [name='id_ik'] option").css("display", "none");
        $("#modalFormRenstra [name='id_ik'] option[data-sasaran='"+id_parent+"']").css("display", "block");

        //$("#modalFormRenstra [name='id_parent']").val(id_parent);

        $("#modalFormRenstra [name='id_ik']").select2('destroy');
        $("#modalFormRenstra [name='id_ik']").select2({dropdownParent: $("#modalFormRenstra .modal-content")});
        $("#modalFormRenstra [name='id_ik']").change();*/

        $("#modalFormRenstra [name='id_ik']").select2('destroy');
        $("#modalFormRenstra [name='id_ik']").empty().change();
        var p ={
            kategori: $("#kategori_indikator").val(),
            id_unit:$("#id_unit").val(),
            id_daerah:$("#id_daerah").val(),
            id_parent:id_parent,
            with_parent:1,
            id_renstra:$('#modalFormRenstra [name="id_renstra"]').val()
        }
        initSelect2Renstra($('#modalFormRenstra [name="id_ik"]'),p,$("#modalFormRenstra"));
    });

    // $("#modalFormRenstra [name='id_parent_sel']").change();

    $('#modalFormRenstra form').submit(function (e) {
        e.preventDefault();
        var formData = new FormData($('#modalFormRenstra form')[0]);
        $("#modalFormRenstra button").prop("disabled", true);
        $.ajax({
            url: base_url + "/renstra/rencana/save",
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
                dTable.ajax.reload();
            },
            complete: function () {
                $("#modalFormRenstra button").prop("disabled", false);
            }
        })
    });
    $('#modalFormRenstraKinerja form').submit(function (e) {
        e.preventDefault();
        var formData = new FormData($('#modalFormRenstraKinerja form')[0]);
        $("#modalFormRenstraKinerja button").prop("disabled", true);
        $.ajax({
            url: base_url + "/renstra/rencana/saveindikator",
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
                $("#modalFormRenstraKinerja").modal("hide");
                dTable.ajax.reload();
            },
            complete: function () {
                $("#modalFormRenstraKinerja button").prop("disabled", false);
            }
        })
    });
    var tableMisiGroupColumn = 1;
    var dTable = $('#tableMisi').DataTable({
        ajax: {
            url : base_url + "/renstra/rencana/grid",
            type: "post",
            data: function (param) {
                return $.extend( {}, param, {
                    "kategori":$("#kategori").val(),
                    "kategori_indikator":$("#kategori_indikator").val(),
                    "id_unit":$("#id_unit").val(), "id_daerah":$("#id_daerah").val(),
                    "with_parent":1,"with_periode":1,"with_ik":1,"show_indikator":true});
            }
        },
        autoWidth: false,
        // responsive: true,
        columns: [
            {
                data: "urut",
                class:'text-center'
            },
            {
                data: "uraian_parent"
            },
            {
                data: "uraian_ik"
            },
            {
                data: "uraian",
                orderable: false,
                render: function (data, type, row){
                    var tahun = "<br>";

                    if(row.periode_status) {
                        var periode_status_list = row.periode_status.split(",");
                        periode_status_list.forEach(function (item) {
                            var status = item.split("|");
                            if (status[1] == 1) tahun += '<span class="label label-primary">' + status[0] + '</span> ';
                        });
                    }

                    var indikator = "";
                    if(row.indikator && row.indikator.length > 0) {
                        indikator += "<br>&nbsp;";
                        indikator += "<table class='table table-condensed table-bordered'>";
                        var headerTahun = "";
                        for(var i=periodeMulai; i<= periodeSelesai; i++){
                            headerTahun += "<th>"+i+"</th>";
                        }
                        indikator += "<tr>" +
                            "<th width='1%'>No</th>" +
                            "<th>Indikator</th>" +
                            "<th>Satuan</th>" +
                            headerTahun +
                            "<th></th>" +
                            "</tr>";
                        row.indikator.forEach(function (item, index) {
                            var target = "";
                            for(var i=periodeMulai; i<= periodeSelesai; i++){
                                var kinerja = null;
                                if(item.kinerja) {
                                    item.kinerja.forEach(function (itemKinerja) {
                                        if (itemKinerja.tahun == i) kinerja = itemKinerja;
                                    });
                                }
                                if(kinerja == null) target += "<td class='text-center'>-</td>";
                                if(kinerja != null) target += "<td class='text-center'>"+kinerja.target_renstra+"</td>";
                            }
                            indikator += "<tr>" +
                                "<td style='width: 60px;' class='text-center'>" + item.urut + "</td>" +
                                "<td>" +
                                item.uraian +
                                /*( item.cara_pengukuran ? "<pre><a class='btn btn-block btn-icon btn-xs pl-0 text-left' data-toggle='collapse' href='#"+item.id_detail_renstra+"' aria-expanded='false'>Cara Pengukuran : </i></a>" +
                                    "<div class='collapse show' id='"+item.id_detail_renstra+"'>" + item.cara_pengukuran + "</div></pre>" : "" ) +
                               */
                                "</td>" +
                                "<td>" + item.satuan + "</td>" +
                                target+
                                "<td>" +
                                "<button class='btn btn-xs btn-icon btn-success btn-edit-indikator' data-index='"+index+"' data-toggle='tooltip' title='Edit Indikator'><i class='fa fa-edit'></i></button>"+
                                "<button class='btn btn-xs btn-icon btn-danger btn-delete-indikator' data-index='"+index+"' data-toggle='tooltip' title='Delete Indikator'><i class='fa fa-trash'></i></button>"+
                                "</td>" +
                                "</tr>";
                        });
                        indikator += "</table></div>";
                    }
                    return row.uraian + tahun +
                        //(row.definisi_operasional ? "<pre class='m-0'><span style='font-weight: 600;'>Nomenklatur          : </span>" + row.definisi_operasional + "</pre>" : "") +
                        //(row.uraian_ik ? "<pre class='m-0'><span style='font-weight: 600;'>Indikator Kinerja    : </span>" + row.uraian_ik + "</pre>" : "") +
                        indikator;
                }
            },
            {
                data: "",
                render: function (data, type, row) {
                    var unitpj = "";
                    if(row.unit_pj) {
                        var unit_list = row.unit_pj.split(",");
                        var separator =', ';
                        var i=0;
                        unit_list.forEach(function (item) {
                            i++;
                            var unit = item.split("#");
                            unitpj += unit[1];
                            if(i < unit_list.length) unitpj += separator;
                        });
                    }
                    return unitpj;
                }
            },
            {
                data: null,
                render: function (data, type, row) {
                    return "" +
                        (row.is_aktif_parent == '1' ? "<button class='btn btn-xs btn-icon btn-default btn-edit-renstra' data-toggle='tooltip' title='Edit rencana'><i class='fa fa-edit'></i></button>" : "") +
                        "<button class='btn btn-xs btn-icon btn-primary btn-tambah-indikator' data-toggle='tooltip' title='Tambah Indikator'><i class='fa fa-plus-circle'></i></button>";
                }
            }
        ],
        /* columnDefs: [
             { visible: false, targets: tableMisiGroupColumn },
         ],*/
        order: [[ 1, 'asc' ],[ 2, 'asc' ]],
        rowGroup: {
            dataSrc: [ 'uraian_parent', 'uraian_ik']
        },
        columnDefs: [ {
            targets: [ 1, 2 ],
            visible: false
        } ],
        "dom": '<"newtoolbar">frtip',
        drawCallback: function (settings) {

            //region renstra
            $("#tableMisi .btn-edit-renstra").click(function () {
                var data = dTable.row( $(this).parents("tr") ).data();
                if(data.periode_status) {
                    var periode_status_list = data.periode_status.split(",");

                    periode_status_list.forEach(function (item) {
                        var status = item.split("|");
                        $("[name='is_aktif_periode[" + status[0] + "]']").prop("checked", status[1] == '1');
                    });
                }

                if(data.unit_pj) {
                    var unit_list = data.unit_pj.split(",");

                    unit_list.forEach(function (item) {
                        var status = item.split("#");
                        var option = new Option(status[1], item, true, true);
                        $("#id_unit_pj").append(option).trigger('change');
                    });
                }

                if(data.pegawai_pj) {
                    var pegawai_list = data.pegawai_pj.split(",");

                    pegawai_list.forEach(function (item) {
                        var status = item.split("#");
                        var option = new Option(status[1], item, true, true);
                        $("#penanggung_jawab").append(option).trigger('change');
                    });
                }

                $('#modalFormRenstra form [name="id_detail_renstra"]').val(data.id_detail_renstra);
                $('#modalFormRenstra form [name="id_parent"]').val(data.id_parent);
                $('#modalFormRenstra form [name="id_ik"]').val(data.id_ik);
                $('#modalFormRenstra form [name="is_aktif"]').prop("checked", data.is_aktif == '1');
                $('#modalFormRenstra form [name="urut"]').val(data.urut);
                $('#modalFormRenstra form [name="uraian"]').val(data.uraian);
                // $('#modalFormRenstra form [name="id_unit_pj[]"]').val(data.unit_pj);
                $('#modalFormRenstra form [name="id_daerah_pj"]').val(data.id_daerah);
                // $('#modalFormRenstra form [name="penanggung_jawab[]"]').val(data.pegawai_pj);
                $('[name="id_unit"]').val(data.id_unit)
                $('[name="id_daerah"]').val(data.id_daerah);
                $('#modalFormRenstra form [name="definisi_operasional"]').val(data.definisi_operasional);
                $('#modalFormRenstra form .select2').trigger("change.select2");

                $("#modalFormRenstra .modal-title").html("Edit rencana" );
                $('#modalFormRenstra').modal("show");
            });

            $("#tableMisi .btn-tambah-renstra").click(function () {
                $('#modalFormRenstra form [name="id_parent"]').val($(this).data("id_parent"));
                $('#modalFormRenstra form .select2').trigger("change.select2");
                $('#modalFormRenstra form [name="id_parent"]').trigger("change");

                $("#modalFormRenstra .modal-title").html("Tambah Rencana" );

                $('#modalFormRenstra').modal("show");
            });
            //endregion

            //region indikator
            $("#tableMisi .btn-tambah-indikator").click(function () {
                var data = dTable.row( $(this).parents("tr") ).data();
                disableTargetKinerja(data);

                $('#modalFormRenstraKinerja form [name="id_parent"]').val(data.id_detail_renstra);
                $('#modalFormRenstraKinerja form [name="id_ik"]').val(data.id_ik);
                $('[name="id_unit"]').val(data.id_unit)
                $('[name="id_daerah"]').val(data.id_daerah);

                $("#modalFormRenstraKinerja .modal-title").html("Tambah Indikator dan Target");
                $('#modalFormRenstraKinerja').modal("show");
            });
            $("#tableMisi .btn-delete-indikator").click(function () {
                var data = dTable.row($(this).parents("tr")).data();
                var indikator = data.indikator[$(this).data('index')];

                swal({
                    title: "Hapus Indikator",
                    text: "Anda yakin akan menghapus Indikator  - '"+indikator.uraian+"' ini ?",
                    type: "warning",
                    showDenyButton: true,
                    showCancelButton: true,
                    cancelButtonText: "Batal",
                    confirmButtonText: "Hapus",
                    closeOnConfirm: true,
                }).then(function (willSend) {
                    if (willSend) {
                        $.ajax({
                            url: base_url + "/renstra/rencana/deleteindikator",
                            type: "post",
                            data: $.param({id_detail_renstra: indikator.id_detail_renstra, id_kinerja_renstra: indikator.kinerja[0].id_kinerja_renstra}),
                            success: function (response) {
                                if(response.type == 'success') {
                                    dTable.ajax.reload();
                                }else{
                                    $.toast({
                                        heading: 'Danger',
                                        text: response.message,
                                        showHideTransition: 'slide',
                                        icon: 'error',
                                        loaderBg: '#f2a654',
                                        position: 'top-right'
                                    })
                                    // toastr.error('Terjadi Kegagalan', response.message, {showMethod: "slideDown", progressBar: "true"});
                                }
                            }
                        })
                    }else{}
                });
            });
            $("#tableMisi .btn-edit-indikator").click(function () {
                var data = dTable.row( $(this).parents("tr") ).data();
                var indikator = data.indikator[$(this).data('index')];
                disableTargetKinerja(data);

                if(indikator.unit_pj) {
                    var unit_list = indikator.unit_pj.split(",");

                    unit_list.forEach(function (item) {
                        var status = item.split("#");
                        var option = new Option(status[1], item, true, true);
                        $("#id_unit_pj_ik").append(option).trigger('change');
                    });
                }

                if(indikator.pegawai_pj) {
                    var pegawai_list = indikator.pegawai_pj.split(",");

                    pegawai_list.forEach(function (item) {
                        var status = item.split("#");
                        var option = new Option(status[1], item, true, true);
                        $("#penanggung_jawab_ik").append(option).trigger('change');
                    });
                }

                $('#modalFormRenstraKinerja form [name="id_parent"]').val(data.id_detail_renstra);
                $("#modalFormRenstraKinerja form [name='id_ik']").val(data.id_ik);
                $('#modalFormRenstraKinerja form [name="id_detail_renstra"]').val(indikator.id_detail_renstra);
                $('[name="id_unit"]').val(data.id_unit)
                $('[name="id_daerah"]').val(data.id_daerah);
                indikator.kinerja.forEach(function (item){
                    $('#modalFormRenstraKinerja form [name="id_kinerja_renstra['+item.tahun+']"]').val(item.id_kinerja_renstra);
                    $('#modalFormRenstraKinerja form [name="target['+item.tahun+']"]').val(item.target_renstra);
                });
                $('#modalFormRenstraKinerja form [name="urut"]').val(indikator.urut);
                $('#modalFormRenstraKinerja form [name="satuan"]').val(indikator.satuan);
                $('#modalFormRenstraKinerja form [name="uraian"]').val(indikator.uraian);
                // $('#modalFormRenstraKinerja form [name="id_unit_pj[]"]').val(indikator.unit_pj);
                $('#modalFormRenstraKinerja form [name="id_daerah_pj"]').val(data.id_daerah);
                //$('#modalFormRenstraKinerja form [name="penanggung_jawab[]"]').val(indikator.pegawai_pj);
                $('.summernote[name="cara_pengukuran"]').summernote('code', indikator.cara_pengukuran);

                $('#modalFormRenstraKinerja form .select2').trigger("change.select2");
                $("#modalFormRenstraKinerja .modal-title").html("Edit Indikator Kinerja dan Target");
                $('#modalFormRenstraKinerja').modal("show");
            });
            //endregion
            $("[data-toggle='tooltip']").tooltip();
        }
    });

    $('#demo-custom-toolbar').appendTo($("div.newtoolbar"));
    /*$('#tableMisi').on( 'click', 'tr', function () {
        if ( $(this).hasClass('selected') ) {
            $(this).removeClass('selected');
        }
        else {
            dTable.$('tr.selected').removeClass('selected');
            $(this).addClass('selected');
        }
    } );*/

    function disableTargetKinerja(data){
        var periode_status_list = data.periode_status.split(",");
        periode_status_list.forEach(function (item) {
            var status = item.split("|");
            $('#modalFormRenstraKinerja form [name="id_kinerja_renstra[' + status[0] + ']"]').prop("disabled", status[1]=='0');
            $('#modalFormRenstraKinerja form [name="target[' + status[0] + ']"]').prop("disabled", status[1]=='0');
        });
    }

    var param = {
        kategori :'VS',
        id_unit:$("#id_unit").val(),
        id_daerah:$("#id_daerah").val()
    }

    renstraaktifrencana(param);

    $("#id_unit").on('change',function(){
        $('[name="id_unit"]').val($("#id_unit").val());
        $('[name="id_daerah"]').val($("#id_daerah").val());
        var param = {
            kategori :'VS',
            id_unit:$("#id_unit").val(),
            id_daerah:$("#id_daerah").val()
        }
        renstraaktifrencana(param);
        dTable.ajax.reload();
    });
    $("#id_daerah").on('change',function(){
        $('[name="id_unit"]').val($("#id_unit").val());
        $('[name="id_daerah"]').val($("#id_daerah").val());
        var param = {
            kategori :'VS',
            id_unit:$("#id_unit").val(),
            id_daerah:$("#id_daerah").val()
        }
        renstraaktifrencana(param);
        dTable.ajax.reload();
    });

    var pp ={
        kategori: $("#kategori").val(),
        id_unit:$("#id_unit").val(),
        id_daerah:$("#id_daerah").val(),
        id_renstra:$('#modalFormRenstra [name="id_renstra"]').val()
    }

    var p ={
        kategori: $("#kategori_indikator").val(),
        id_unit:$("#id_unit").val(),
        id_daerah:$("#id_daerah").val(),
        with_parent:1,
        id_renstra:$('#modalFormRenstra [name="id_renstra"]').val()
    }

    initSelect2Renstra($('#modalFormRenstra form [name="id_parent"]'),pp,$("#modalFormRenstra"));
    initSelect2Renstra($('#modalFormRenstra form [name="id_ik"]'),p,$("#modalFormRenstra"));
    initSelect2UnitTag($("#id_unit_pj"),'',$("#modalFormRenstra"),true);
    initSelect2PegawaiTag($("#penanggung_jawab"),'',$("#modalFormRenstra"));

    initSelect2UnitTag($("#id_unit_pj_ik"),'',$("#modalFormRenstraKinerja"),true);
    initSelect2PegawaiTag($("#penanggung_jawab_ik"),'',$("#modalFormRenstraKinerja"));
});