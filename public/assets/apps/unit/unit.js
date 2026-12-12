$(document).ready(function (){
    var p ={
        'tag':'bidang',
        'id_parent':'',
        'kode_unsur':''
    }
    initSelect2Unsur($("#kode_unsur"),p,'',true);

    var tabunit = {
        init: function () {
            $(".page-form").hide();
            $(".page-content").show();

            var param = {
                "responsive": true,
                "sAjaxSource": base_url + "/module/master/gridunit?admin=1&kategori="+$("#tag").val(),
                "aoColumns": [

                    /* { //Level
                         "mData": null,
                         "mRender": function (data, type, row) {
                             return row.kategori_unit;
                         }
                     },*/

                    { //Level
                        "mData": 'kode',
                        "mRender": function (data, type, row) {
                            return row.kode;
                        }
                    },
                    {
                        "mData": 'keterangan',
                        "mRender": function (data, type, row) {
                            return row.keterangan;
                        }
                    },
                    {
                        "mData": 'is_aktif',
                        "mRender": function (data, type, row) {
                            return (row.is_aktif==1?' <span class="badge badge-success">Aktif</span>':' <span class="badge badge-warning">Non Aktif</span>' );
                        }
                    },
                    { //Level
                        "mData": 'unsur_unit',
                        "mRender": function (data, type, row) {
                            var unsur_unit = "";
                            if(row.unsur_unit) {
                                var unit_list = row.unsur_unit.split(",");
                                var separator ='';
                                var i=0;
                                unit_list.forEach(function (item) {
                                    i++;
                                    var unit = item.split("#");
                                    unsur_unit += "<li>"+unit[0] +'. '+unit[1]+"</li>";
                                    if(i < unit_list.length) unsur_unit += separator;
                                });
                            }
                            return "<ul>"+unsur_unit+"</ul>";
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
                /*buttons: [
                    {
                        text: 'Tambah',
                        action: function (e, dt, node, config) {
                            $(".page-form #formunit")[0].reset();
                            $(".page-content").slideUp();
                            $(".page-form").fadeIn();
                        }
                    }
                ],*/
                "fnDrawCallback": function (oSettings) {

                }
            };
            var oTable = $("#unit-datatable").DataTable(param);

            $("#btnTambahUnitKerja").click(function (){
                $(".page-form #formunit")[0].reset();
                $(".page-form #formunit [name='id_unit']").val("");
                $(".page-content").hide();
                $(".page-form").fadeIn();
            });

            $(document).on('click', '#formunit .btn-cancel', function () {
                $(".page-form #formunit")[0].reset();
                $(".page-form #formunit [name='id_unit']").val("");
                $(".page-form").hide();
                $(".page-content").fadeIn();
            });

            $(document).on('click', '#unit-datatable .btn-edit', function () {
                // var aData = oTable.row(this).data();
                var aData = oTable.row($(this).closest('tr')).data();
                if(!aData) var aData = oTable.row(this).data();
                for (var key in aData) {
                    try {
                        $('#formunit [name=' + key + ']').val(aData[key]);

                        if (aData['is_aktif'] == 0) $('#formunit [name="is_aktif"]').prop('checked', false);
                        else $('#formunit [name="is_aktif"]').prop('checked', true);

                        var unit_list = aData.unsur_unit.split(",");
                        var separator =', ';
                    } catch (err) {
                    }
                }

                var i=0;
                if(unit_list) {
                    unit_list.forEach(function (item) {
                        i++;
                        var unit = item.split("#");
                        var option = new Option(unit[1], unit[0], true, true);
                        $("#kode_unsur").append(option).trigger('change');
                    });
                }
                $(".page-content").hide();
                $(".page-form").fadeIn();

            });

            $(document).on('click', '#unit-datatable .btn-delete', function () {
                var aData = oTable.row(this).data();
                $.ajax({
                    url: base_url + "/module/master/delete_unit",
                    type: "post",
                    data: $.param({id_unit: aData.id_unit}),
                    success: function (response) {
                        m = JSON.parse(response);
                        if(m.type=='success') toastr.success("", m.message, {showMethod: "slideDown", progressBar: "true"});
                        else toastr.error("", m.message, {showMethod: "slideDown", progressBar: "true"});
                        oTable.ajax.reload();
                    }
                })
            });

            $('#formunit [name="is_aktif"]').on('click',function(){
                if($(this).is(':checked')) $('#formunit [name="is_aktif"]').val(1);
                else $('#formunit [name="is_aktif"]').val(0);
            })

            $('#formunit').submit(function (e) {
                e.preventDefault();

                var formData = new FormData($("#formunit")[0]);

                $.ajax({
                    url: base_url + "/module/master/simpan_unit",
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
                        $("#kode_unsur").empty().change();
                        $(".page-form #formunit")[0].reset();
                        $(".page-form").hide();
                        $(".page-content").show();
                        oTable.ajax.reload();
                    }
                });
            });
        }
    }

    tabunit.init();
});
