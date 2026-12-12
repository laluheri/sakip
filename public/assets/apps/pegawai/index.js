$(document).ready(function () {
    var aPos="";
    var aData="";
    $(".select2").select2();
    var oTable = $('#tablePegawai').DataTable({
        "sAjaxSource": base_url + "kepegawaian/home/gridpegawai",
        "aoColumns": [
            {
                "mData": null,
                "mRender": function (data, type, row) {
                    return row.tag_nik +'. '+row.nik;
                }
            },
            {
                "mData": null,
                "mRender": function (data, type, row) {
                    return row.nama +' <br>Unit: <b>'+row.keterangan+'</b>, <i>'+row.tag_daerah +' ' + row.daerah+'</i>';
                }
            },
            { // Email
                "mData": null,
                "mRender": function (data, type, row) {
                    return row.email ? row.email : "-";
                }
            },
            { //Level
                "mData": null,
                "mRender": function (data, type, row) {
                    return row.last_update;
                }
            },
            {
                "mData": null,
                "mRender": function (data, type, row) {
                     return "<button class='btn btn-primary btn btn-sm btn-icon btn-pure btn-edit'><i class='icon wb-edit'></i></button> " ;
                }
            }
        ],
        dom: 'Bfrtip',
        buttons: [
            {
                text: 'Tambah',
                action: function ( e, dt, node, config ) {
                    location.href=base_url+'kepegawaian/home/add';
                }
            }
        ],
        "fnDrawCallback": function (oSettings) {

        }
    });

    $("#addToTable").click(function() {
        location.href=base_url+'kepegawaian/home/add';
    })
    $(document).on('click', '#tablePegawai .btn-edit', function () {
        var aData = oTable.row($(this).closest('tr')).data();

        $.ajax({
            url: base_url+"kepegawaian/home/edit",
            type: "post",
            data: $.param({id: aData.id_pegawai,biodata:JSON.stringify(aData)}),
            success: function (response) {
                $(".page-content").html(response);
               tabbiodata.init();
            }
        })
    });

    capitalize=function(str) {
        strVal = '';
        str = str.split(' ');
        for (var chr = 0; chr < str.length; chr++) {
            strVal += str[chr].substring(0, 1).toUpperCase() + str[chr].substring(1, str[chr].length) + ' '
        }
        return strVal
    };

    validateTipeDokumen = function(fileName){
        var file_array = fileName.split(".");
        var file_array1 = file_array[1].toLowerCase();
        if (file_array1 == 'pdf' || file_array1 == 'jpeg' || file_array1 == 'jpg' || file_array1 == 'png')
        {
            return true;
        }
        else {
            toastr.error("", 'Upload gagal. Ekstensi dokumen tidak sesuai.', {
                showMethod: "slideDown",
                progressBar: "true"
            });
        }
    };


    $(document).on('click', '#tab-unit', function () {
        var raw = $('#tmp-biodata').html();
        j = JSON.parse(raw);
       $.ajax({
            url: base_url+"kepegawaian/home/unit",
            type: "post",
            data: $.param({id: j.id_pegawai}),
            success: function (response) {
                $("#content .tab-content").html(response);
                 tabunit.init(j.id_pegawai);
            }
        })
    });

    var tabbiodata = {
        init: function(){
            var raw = $('#tmp-biodata').html();
            j = JSON.parse(raw);
            for (var key in j) {
                try {
                    $('#formBiodata #' + key).val(j[key]);
                } catch (err) {
                }
            }

            $('#formBiodata').submit(function(e) {
                e.preventDefault();
                var fileName= $('#formBiodata input[name="foto"]').val();
                var formData = new FormData($("#formBiodata")[0]);
                if(fileName) validateFoto(fileName);
                $.ajax({
                    url: base_url+"kepegawaian/proses/simpanbiodata",
                    type: "post",
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function (response) {
                        m= JSON.parse(response);
                        if(m.type=='success') toastr.success("", m.message, {showMethod: "slideDown", progressBar: "true"});
                        else toastr.error("", m.message, {showMethod: "slideDown", progressBar: "true"});
                    }
                })
            });

        }
    }


    var tabunit = {
        init: function(id){
            $(".divUnit").hide();
            $(".divDataUnit").show();
            var param =  {
                "responsive":true,
                "sAjaxSource": base_url + "kepegawaian/home/gridunit/"+id,
                "aoColumns": [
                    {
                        "mData": null,
                        "mRender": function (data, type, row) {
                            return row.unit;
                        }
                    },
                    {
                        "mData": null,
                        "mRender": function (data, type, row) {
                            return row.periode_mulai;
                        }
                    },
                    {
                        "mData": null,
                        "mRender": function (data, type, row) {
                            if(row.is_aktif==1) return '<span class="label label-success">Aktif</span>';
                            else return '<span class="label label-danger">Tdk Aktif</span>'
                        }
                    },
                    {
                        "mData": null,
                        "mRender": function (data, type, row) {
                            return row.last_update;
                        }
                    },
                    {
                        "mData": null,
                        "mRender": function (data, type, row) {
                            return "<button class='btn btn-primary btn btn-sm btn-icon btn-pure btn-edit'><i class='icon wb-edit'></i></button> " +
                                "<button class='btn btn-danger btn btn-sm btn-icon btn-pure btn-delete'><i class='icon wb-trash'></i></button>";
                        }
                    }
                ],
                dom: 'Bfrtip',
                buttons: [
                    {
                        text: 'Tambah',
                        action: function ( e, dt, node, config ) {
                            $(".divDataUnit").slideUp();
                            $(".divUnit").fadeIn();
                            $('#formUnit [name="id_unit"]').select2();
                        }
                    }
                ],
                "fnDrawCallback": function (oSettings) {

                }
            };
            var uTable = $("#tableUnit").DataTable(param);

            $("#addUnit").click(function() {
                $(".divDataUnit").slideUp();
                $(".divUnit").fadeIn();
                $('#formUnit [name="id_unit"]').select2();
            })

            $(document).on('click', '#formUnit .btn-cancel', function () {
                $(".divUnit #formUnit")[0].reset();
                $(".divUnit").hide();
                $(".divDataUnit").fadeIn();
            });

            $(document).on('click', '#tableUnit .btn-edit', function () {
                aData = uTable.row($(this).closest('tr')).data();
                $('#formUnit [name="id_unit"]').select2();
                $('#formUnit [name="id_unit"]').val(aData['id_unit']).trigger('change');
                if(aData['is_aktif']==0) $('#formUnit [name="is_aktif"]').prop('checked',false);
                else $('#formUnit [name="is_aktif"]').prop('checked',true);

                for (var key in aData) {
                    try {
                        if(key!='is_aktif') $('#formUnit [name=' + key+']').val(aData[key]);
                    } catch (err) {
                    }
                }
                $(".divDataUnit").hide();
                $(".divUnit").fadeIn();

            });

            $(document).on('click', '#tableUnit .btn-delete', function () {
                aData = uTable.row($(this).closest('tr')).data();
                $.ajax({
                    url: base_url+"kepegawaian/proses/deleteunit",
                    type: "post",
                    data: $.param({id_unit: aData.id_unit, id_pegawai:aData.id_pegawai}),
                    success:function (response) {
                        m= JSON.parse(response);
                        if(m.type=='success') toastr.success("", m.message, {showMethod: "slideDown", progressBar: "true"});
                        else toastr.error("", m.message, {showMethod: "slideDown", progressBar: "true"});
                        uTable.ajax.reload();
                    }
                })
            });

            $('#formUnit').submit(function(e) {
                e.preventDefault();
                var formData = $("#formUnit").serialize();
                $.ajax({
                    url: base_url+"kepegawaian/proses/simpanunit",
                    type: "post",
                    data: formData,
                    success:function (response) {
                        m= JSON.parse(response);
                        if(m.type=='success') toastr.success("", m.message, {showMethod: "slideDown", progressBar: "true"});
                        else toastr.error("", m.message, {showMethod: "slideDown", progressBar: "true"});
                        $(".divUnit #formUnit")[0].reset();
                        $(".divUnit").hide();
                        $(".divDataUnit").show();
                        uTable.ajax.reload();
                    }
                })
            });
        }
    }
});