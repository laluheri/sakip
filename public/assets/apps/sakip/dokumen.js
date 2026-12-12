$(document).ready(function (){
    var tabdokumen = {
        init: function () {
            $(".page-form").hide();
            $(".page-content").show();

            if ( $.fn.DataTable.isDataTable('#dokumen-datatable') ) {
                //$('#dokumen-datatable').DataTable().destroy();
                $('#dokumen-datatable').DataTable().ajax.reload(null, false);
                return;
            }

            var param = {
                "responsive": true,
                "id": "dokumen-datatable",
                "sAjaxSource": base_url + "/sakip/laporan/griddokumen",
                "fnServerParams": function (aoData) {
                    aoData.push({"name": "tahun", "value": $("#tahun").val()});
                    aoData.push({"name": "id_unit", "value": $("#id_unit").val()});
                },
                "aoColumns": [
                    { //Level
                        "mData": 'tahun',
                        "mRender": function (data, type, row) {
                            return row.tahun;
                        }
                    },
                    { //Level
                        "mData": 'unit',
                        "mRender": function (data, type, row) {
                            return row.unit;
                        }
                    },
                    {
                        "mData": 'kategori_dokumen',
                        "mRender": function (data, type, row) {
                            return row.kategori_dokumen +
                                (row.is_aktif==1?' <span class="badge badge-success">Aktif</span>':' <span class="badge badge-warning">Non Aktif</span>' );
                        }
                    },
                    { //Level
                        "mData": null,
                        "mRender": function (data, type, row) {
                            return row.judul_dokumen;
                        }
                    },
                    { //Level
                        "mData": 'last_update',
                        "mRender": function (data, type, row) {
                            return formatDateTime(row.last_update);
                        }
                    },
                    { //Level
                        "mData": 'path_dokumen',
                        "mRender": function (data, type, row) {
                            var path_dokumen = "";
                            if(row.path_dokumen) path_dokumen = '<a href="'+base_url +'/'+row.path_dokumen+'" target="_blank">File</a>';
                            return path_dokumen;
                        }
                    },

                    {
                        "mData": null,
                        "mRender": function (data, type, row) {
                            return "<button class='btn btn-default btn btn-sm btn-icon btn-pure btn-edit'><i class='fa fa-edit'></i></button> " +
                                "&nbsp;<button class='btn btn-danger btn btn-sm btn-icon btn-pure btn-delete'><i class='fa fa-trash-o'></i></button>";
                        }
                    }
                ],
                dom: 'Bfrtip',
                width:'100%',
                responsive:true,
                buttons: [
                    {
                        text: 'Tambah',
                        action: function (e, dt, node, config) {
                            $("#formdokumen")[0].reset();
                            $('input[name="id_dokumen"]').val('');
                            $('input[name="path_dokumen"]').val('');
                            $("#addEditModal").modal('show');
                        }
                    }
                ],
                "fnDrawCallback": function (oSettings) {

                }
            };
            var oTable = $("#dokumen-datatable").DataTable(param);


            $(document).on('click', '#formdokumen .btn-close', function () {
                $("#formdokumen")[0].reset();
                $('input[name="id_dokumen"]').val('');
                $('input[name="path_dokumen"]').val('');
                $(".page-form").hide();
                $(".page-content").fadeIn();
                $("#addEditModal").modal('hide');
            });

            $(document).on('click', '#dokumen-datatable .btn-edit', function () {
                // var aData = oTable.row(this).data();
                var aData = oTable.row($(this).closest('tr')).data();
                if(!aData) var aData = oTable.row(this).data();
                for (var key in aData) {
                    try {
                        $('#formdokumen [name=' + key + ']').val(aData[key]);

                        if (aData['is_aktif'] == 0) $('#formdokumen [name="is_aktif"]').prop('checked', false);
                        else $('#formdokumen [name="is_aktif"]').prop('checked', true);
                    } catch (err) {
                    }
                }
                $(".page-content").hide();
                $(".page-form").fadeIn();
                $("#addEditModal").modal('show');

            });

            $(document).on('click', '#dokumen-datatable .btn-delete', function () {
                var aData = oTable.row($(this).parents('tr')).data();
                if(!aData) var aData = oTable.row(this).data();
                $.ajax({
                    url: base_url + "/sakip/laporan/delete_dokumen",
                    type: "post",
                    data: $.param({id_dokumen: aData.id_dokumen}),
                    success: function (response) {
                        m = JSON.parse(response);
                        if(m.type=='success') {
                            $.toast({
                                heading: 'Success',
                                text: m.message,
                                showHideTransition: 'slide',
                                icon: 'success',
                                loaderBg: '#f96868',
                                position: 'top-right'
                            })
                        } else {
                            $.toast({
                                heading: 'Danger',
                                text: m.message,
                                showHideTransition: 'slide',
                                icon: 'error',
                                loaderBg: '#f2a654',
                                position: 'top-right'
                            })
                        }
                        oTable.ajax.reload();
                    }
                })
            });

            $('#formdokumen [name="is_aktif"]').on('click',function(){
                if($(this).is(':checked')) $('#formdokumen [name="is_aktif"]').val(1);
                else $('#formdokumen [name="is_aktif"]').val(0);
            })

            $('#formdokumen').submit(function (e) {
                e.preventDefault();

                var formData = new FormData($("#formdokumen")[0]);

                $.ajax({
                    url: base_url + "/sakip/laporan/simpan_dokumen",
                    type: "post",
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function (response) {
                        var m = JSON.parse(response);
                        if (m.status === "ok") {
                            $.toast({
                                heading: 'Success',
                                text: m.message,
                                showHideTransition: 'slide',
                                icon: 'success',
                                loaderBg: '#f96868',
                                position: 'top-right'
                            })
                        } else {
                            $.toast({
                                heading: 'Danger',
                                text: m.message,
                                showHideTransition: 'slide',
                                icon: 'error',
                                loaderBg: '#f2a654',
                                position: 'top-right'
                            })
                        }
                        $("#formdokumen")[0].reset();
                        $('input[name="id_dokumen"]').val('');
                        $('input[name="path_dokumen"]').val('');
                        $(".page-form").hide();
                        $(".page-content").show();
                        $("#addEditModal").modal('hide');
                        oTable.ajax.reload();
                    }
                });
            });
        }
    }
    $("#tahun").change(function(){
        tabdokumen.init();
    })
    $("#id_unit").change(function(){
        tabdokumen.init();
    })
    tabdokumen.init();
    function formatDateTime(stringMysqlDate) {
        if(!stringMysqlDate) return "-";
        var bulanSingkat = ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Agus", "Sept", "Okt", "Nov", "Des"];
        var arrayDate = stringMysqlDate.split(/[-\s:]+/);

        return arrayDate[2] + "/" + bulanSingkat[arrayDate[1]-1] + "/" + arrayDate[0] + " " + arrayDate[3] + ":" + arrayDate[4];
    }
});
