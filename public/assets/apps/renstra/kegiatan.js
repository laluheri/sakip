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
        $("#modalFormRenstra .modal-title").html("Tambah Kegiatan");
    });
    $('#modalFormRenstraKinerja').on('hidden.bs.modal', function (e) {
        $("#modalFormRenstraKinerja form")[0].reset();
        $("#modalFormRenstraKinerja form [name='id_parent']").val("");
        $("#modalFormRenstraKinerja form [name='id_detail_renstra']").val("");
        $("#modalFormRenstraKinerja form [name='id_kinerja_renstra']").val("");
        $('.summernote[name="cara_pengukuran"]').summernote('code', '');
        $('#modalFormRenstraKinerja form [name^="id_kinerja_renstra"]').prop("disabled", false);
        $('#modalFormRenstraKinerja form [name^="target"]').prop("disabled",false);
        $("#modalFormRenstraKinerja .modal-title").html("Tambah Output Kegiatan dan Target per Tahun");
    });
    $("#btn-tambah").click(function () {
        $("#modalFormRenstra").modal("show");
    });
    $('#modalFormRenstra form').submit(function (e) {
        e.preventDefault();
        var formData = new FormData($('#modalFormRenstra form')[0]);
        $("#modalFormRenstra button").prop("disabled", true);
        $.ajax({
            url: base_url + "/renstra/kegiatan/save",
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
            url: base_url + "/renstra/kegiatan/saveindikator",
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
            url: base_url + "/renstra/kegiatan/grid",
            type: "post",
            data: function (param) {
                return $.extend( {}, param, {"kategori":"KG","with_parent":1,"with_periode":1,"with_ik":1,"show_indikator":true});
            }
        },
        autoWidth: false,
        // responsive: true,
        columns: [
            {
                data: "urut"
            },
            {
                data: "uraian_parent"
            },
           /* {
                data: "uraian_ik"
            },*/
            {
                data: "uraian",
                orderable: false,
                render: function (data, type, row){
                    //status periode
                    var periode_status = "<br>";
                    if(row.periode_status) {
                        var periode_status_list = row.periode_status.split(",");
                        /*periode_status = "" +
                            "<div class='row no-gutters'>";*/
                        periode_status_list.forEach(function (item) {
                            var status = item.split("|");
                            if (status[1] == '1') {
                                periode_status += "<span class='label label-primary'>"+status[0]+"</span> ";
                               // periode_status += "<div class='col-3 col-sm-2 col-md-1'><i class='fa fa-check-square-o text-success'></i> " + status[0] + "</div>";
                            } else {
                                //periode_status += "<div class='col-3 col-sm-2 col-md-1'><i class='fa fa-square-o'></i> " + status[0] + "</div>";
                            }
                        });
                       // periode_status += "</div>";
                    }

                    //indikator
                    var indikator = "";
                    if(row.indikator && row.indikator.length > 0) {
                        indikator += "<div style='margin-top: 10px;'>Output Kegiatan dan Target : ";
                        indikator += "<table class='table table-condensed table-bordered'>";
                        var headerTahun = "";
                        for(var i=periodeMulai; i<= periodeSelesai; i++){
                            headerTahun += "<th style='width: 80px;' class='text-center'>"+i+"</th>";
                        }
                        indikator += "<tr>" +
                            "<th>No</th>" +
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
                                "<td>" + item.urut + "</td>" +
                                "<td>" +
                                item.uraian +
                                /*( item.cara_pengukuran ? "<pre><a class='btn btn-block btn-icon btn-xs pl-0 text-left' data-toggle='collapse' href='#"+item.id_detail_renstra+"' aria-expanded='false'>Cara Pengukuran : </i></a>" +
                                    "<div class='collapse show' id='"+item.id_detail_renstra+"'>" + item.cara_pengukuran + "</div></pre>" : "" ) +
                                */
                                "</td>" +
                                "<td>" + item.satuan + "</td>" +
                                target+
                                "<td>" +
                                "<button class='btn btn-xs btn-icon btn-success btn-edit-indikator' data-index='"+index+"' data-toggle='tooltip' title='Edit Indikator'><i class='fa fa-edit'></i></button> "+
                                "<button class='btn btn-xs btn-icon btn-danger btn-delete-indikator' data-index='"+index+"' data-toggle='tooltip' title='Delete Indikator'><i class='fa fa-trash'></i></button>"+
                                "</td>" +
                                "</tr>";
                        });
                        indikator += "</table></div>";
                    }
                    return  row.uraian +
                        //(row.definisi_operasional ? "<pre class='m-0'><span style='font-weight: 600;'>Sasaran Program   : </span>" + row.definisi_operasional + "</pre>" : "") +
                        periode_status + indikator;
                }
            },
            {
                data: null,
                render: function (data, type, row) {
                    return "" +
                        (row.is_aktif_parent == '1' ? "<button class='btn btn-xs btn-icon btn-default btn-edit-renstra' data-toggle='tooltip' title='Edit Kegiatan'><i class='fa fa-edit'></i></button>" : "") +
                        "<button class='btn btn-xs btn-icon btn-primary btn-tambah-indikator' data-toggle='tooltip' title='Tambah Output Kegiatan'><i class='fa fa-plus-circle'></i></button>";
                }
            }
        ],
        rowGroup: {
            dataSrc: [ 'uraian_parent']
        },
        columnDefs: [ {
            targets: [ 1],
            visible: false
        } ],
        "dom": '<"newtoolbar">frtip',
        drawCallback: function (settings) {
            //group row
            /*var api = this.api();
            var rows = api.rows({page: 'current'}).nodes();
            var last = null;

            api.column(tableMisiGroupColumn, {page: 'current'}).data().each(function (group, i) {
                if (last !== group) {
                    var data = dTable.row($(rows).eq(i)).data();
                    $(rows).eq(i).before(
                        '<tr class="group ' + (data.is_aktif_parent == '1' ? 'bg-green-200' : "bg-grey-100") + '" style="border-top: 3px solid #000!important;">' +
                        '<th colspan="2" style="vertical-align: middle;"><h5 class="m-0">Program: <span style="font-weight: 600">' + group + '</span></h5></th>' +
                        (data.is_aktif_parent == '1' ? "<td class='text-center'><button class='btn btn-xs btn-floating btn-link btn-tambah-renstra' data-id_parent='" + data.id_parent + "' data-toggle='tooltip' title='Tambah Kegiatan'><i class='icon wb-plus'></i></button></td>" : "") +
                        '</tr>'
                    );
                    last = group;
                }
            });
*/
            //region renstra
            $("#tableMisi .btn-edit-renstra").click(function () {
                var data = dTable.row( $(this).parents("tr") ).data();

                $('#modalFormRenstra form [name="id_detail_renstra"]').val(data.id_detail_renstra);
                $('#modalFormRenstra form [name="id_parent"]').val(data.id_parent);
                $('#modalFormRenstra form [name="is_aktif"]').prop("checked", data.is_aktif == '1');
                $('#modalFormRenstra form [name="urut"]').val(data.urut);
                $('#modalFormRenstra form [name="uraian"]').val(data.uraian);
                $('#modalFormRenstra form [name="definisi_operasional"]').val(data.definisi_operasional);
                var periode_status_list = data.periode_status.split(",");
                periode_status_list.forEach(function (item) {
                    var status = item.split("|");
                    $("[name='is_aktif_periode["+status[0]+"]']").prop("checked", status[1] == '1');
                });

                $('#modalFormRenstra form .select2').trigger("change.select2");

                $("#modalFormRenstra .modal-title").html("Edit Program" );
                $('#modalFormRenstra').modal("show");
            });
            $("#tableMisi .btn-tambah-renstra").click(function () {
                $('#modalFormRenstra form [name="id_parent"]').val($(this).data("id_parent"));
                $('#modalFormRenstra form .select2').trigger("change.select2");
                $('#modalFormRenstra form [name="id_parent"]').trigger("change");

                $("#modalFormRenstra .modal-title").html("Tambah Kegiatan" );
                $('#modalFormRenstra').modal("show");
            });
            //endregion

            //region indikator
            $("#tableMisi .btn-tambah-indikator").click(function () {
                var data = dTable.row( $(this).parents("tr") ).data();

                $('#modalFormRenstraKinerja form [name="id_parent"]').val(data.id_detail_renstra);
                disableTargetKinerja(data);

                $("#modalFormRenstraKinerja .modal-title").html("Tambah Output Kegiatan dan Target per Tahun");
                $('#modalFormRenstraKinerja').modal("show");
            });
            $("#tableMisi .btn-delete-indikator").click(function () {
                var data = dTable.row($(this).parents("tr")).data();
                var indikator = data.indikator[$(this).data('index')];

                swal({
                    title: "Hapus Indikator",
                    text: "Anda yakin akan menghapus Indikator Kinerja  - '"+indikator.uraian+"' ini ?",
                    type: "warning",
                    showDenyButton: true,
                    showCancelButton: true,
                    cancelButtonText: "Batal",
                    confirmButtonText: "Hapus",
                    closeOnConfirm: true,
                }).then(function (willSend) {
                    if (willSend) {
                        $.ajax({
                            url: base_url + "/renstra/kegiatan/deleteindikator",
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

                $('#modalFormRenstraKinerja form [name="id_parent"]').val(data.id_detail_renstra);
                $('#modalFormRenstraKinerja form [name="id_detail_renstra"]').val(indikator.id_detail_renstra);

                disableTargetKinerja(data);
                indikator.kinerja.forEach(function (item){
                    $('#modalFormRenstraKinerja form [name="id_kinerja_renstra['+item.tahun+']"]').val(item.id_kinerja_renstra);
                    $('#modalFormRenstraKinerja form [name="target['+item.tahun+']"]').val(item.target_renstra);
                });

                $('#modalFormRenstraKinerja form [name="urut"]').val(indikator.urut);
                $('#modalFormRenstraKinerja form [name="satuan"]').val(indikator.satuan);
                $('#modalFormRenstraKinerja form [name="uraian"]').val(indikator.uraian);
                $('.summernote[name="cara_pengukuran"]').summernote('code', indikator.cara_pengukuran);

                $('#modalFormRenstraKinerja form .select2').trigger("change.select2");
                $("#modalFormRenstraKinerja .modal-title").html("Edit  Indikator Kinerja Program dan Target");
                $('#modalFormRenstraKinerja').modal("show");
            });
            //endregion
            $("[data-toggle='tooltip']").tooltip();
        }
    });

    $('#demo-custom-toolbar').appendTo($("div.newtoolbar"));
    $('#tableMisi').on( 'click', 'tr', function () {
        if ( $(this).hasClass('selected') ) {
            $(this).removeClass('selected');
        }
        else {
            dTable.$('tr.selected').removeClass('selected');
            $(this).addClass('selected');
        }
    } );

    function disableTargetKinerja(data){
        var periode_status_list = data.periode_status.split(",");
        periode_status_list.forEach(function (item) {
            var status = item.split("|");
            $('#modalFormRenstraKinerja form [name="id_kinerja_renstra[' + status[0] + ']"]').prop("disabled", status[1]=='0');
            $('#modalFormRenstraKinerja form [name="target[' + status[0] + ']"]').prop("disabled", status[1]=='0');
        });
    }
});