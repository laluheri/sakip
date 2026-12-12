$(document).ready(function (){
    var p ={}

    var tabsatuan = {
        init: function () {
            $(".page-form").hide();
            $(".page-content").show();

            var param = {
                "responsive": true,
                "sAjaxSource": base_url + "/module/master/gridsatuan?admin=1&kategori="+$("#tag").val(),
                "aoColumns": [
                    { //Level
                        "mData": 'satuan'
                    },
                    {
                        "mData": 'uraian_satuan'
                    },
                    {
                        "mData": 'is_aktif',
                        "mRender": function (data, type, row) {
                            return (data==1?' <span class="badge badge-success">Aktif</span>':' <span class="badge badge-warning">Non Aktif</span>' );
                        }
                    },
                    {
                        "mData": null,
                        "mRender": function (data, type, row) {
                            return "<button class='btn btn-primary btn btn-sm btn-icon btn-pure btn-edit'><i class='fa fa-edit'></i></button> ";
                        }
                    }
                ],
                dom: 'frtip',
                width:'100%',
                "fnDrawCallback": function (oSettings) {

                }
            };
            var oTable = $("#satuan-datatable").DataTable(param);

            $("#btnTambahSatuan").click(function (){
                $(".page-content").hide();
                $(".page-form").fadeIn();
            });

            $(document).on('click', '#formsatuan .btn-cancel', function () {
                $(".page-form #formsatuan")[0].reset();
                $(".page-form").hide();
                $(".page-content").fadeIn();
            });

            $(document).on('click', '#satuan-datatable .btn-edit', function () {
                var aData = oTable.row($(this).closest('tr')).data();
                if(!aData) var aData = oTable.row(this).data();
                for (var key in aData) {
                    try {
                        $('#formsatuan [name=' + key + ']').val(aData[key]);

                        if (aData['is_aktif'] == 0) $('#formsatuan [name="is_aktif"]').prop('checked', false);
                        else $('#formsatuan [name="is_aktif"]').prop('checked', true);
                    } catch (err) {
                    }
                }
                $(".page-form #formsatuan [name='satuan_lama']").val(aData['satuan']);

                $(".page-content").hide();
                $(".page-form").fadeIn();
            });

            $(document).on('click', '#satuan-datatable .btn-delete', function () {
                var aData = oTable.row(this).data();
                $.ajax({
                    url: base_url + "/module/master/delete_satuan",
                    type: "post",
                    data: $.param({satuan: aData.satuan}),
                    success: function (response) {
                        m = JSON.parse(response);
                        if(m.type=='success') toastr.success("", m.message, {showMethod: "slideDown", progressBar: "true"});
                        else toastr.error("", m.message, {showMethod: "slideDown", progressBar: "true"});
                        oTable.ajax.reload();
                    }
                })
            });

            $('#formsatuan [name="is_aktif"]').on('click',function(){
                if($(this).is(':checked')) $('#formsatuan [name="is_aktif"]').val(1);
                else $('#formsatuan [name="is_aktif"]').val(0);
            })

            $('#formsatuan').submit(function (e) {
                e.preventDefault();

                var formData = new FormData($("#formsatuan")[0]);

                $.ajax({
                    url: base_url + "/module/master/simpan_satuan",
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
                        $(".page-form #formsatuan")[0].reset();
                        $(".page-form #formsatuan [name='satuan_lama']").val("");
                        $(".page-form").hide();
                        $(".page-content").show();
                        oTable.ajax.reload();
                    }
                });
            });
        }
    }

    tabsatuan.init();
});
