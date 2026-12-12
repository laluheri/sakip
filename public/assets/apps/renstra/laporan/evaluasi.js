$(function () {
    $(".select2").select2();
    initSelect2Unit($("#id_unit"),'');

    var level = $("#level").val();
    $("#tahun").change(function(){
        listData($(this).val(),level);
    });
    var d = new Date();
    var tahun = d.getFullYear();

    var listData = function(tahun,level){
        $.ajax({
            url: base_url + "content/report/evaluasi/" +tahun+"/"+level,
            type: "GET",
            success: function (record) {
                if(record){
                    $(".tbl-evaluasi").html("");
                    $(".tbl-evaluasi").html(record);

                    $(".btn-upload").click(function () {
                        var id = $(this).data("id");
                        var periode = $(this).data("periode");
                        var idunit = $(this).data("unit");
                        $("#formUpload [name='id_evaluasi']").val(id);
                        $("#formUpload [name='id_unit']").val(idunit);
                        $("#formUpload [name='periode']").val(periode);
                        $("#modalUpload").modal('show');
                    });
                }
            }
        });
    }
    listData(tahun);

    validateTipeDokumen = function (fileName) {
        var file_array = fileName.split(".");
        var file_array1 = file_array[1].toLowerCase();
        if (file_array1 == 'pdf' || file_array1 == 'jpeg' || file_array1 == 'jpg' || file_array1 == 'png') {
            return true;
        }
        else {
            toastr.error("", 'Upload gagal. Ekstensi dokumen tidak sesuai.', {
                showMethod: "slideDown",
                progressBar: "true"
            });
            return false;
        }
    }



    $('#formUpload').submit(function(e){
        e.preventDefault();
        var fileName= $('#formUpload input[name="dokumen"]').val();
        var formData = new FormData($("#formUpload")[0]);
        if(fileName) validateTipeDokumen(fileName);
        $.ajax({
            url: base_url+"content/evaluasi/uploadevaluasi",
            type: "post",
            data: formData,
            contentType: false,
            processData: false,
            success:function (response) {
                var m= JSON.parse(response);
                if(m.type=='success') toastr.success("", m.message, {showMethod: "slideDown", progressBar: "true"});
                else toastr.error("", m.message, {showMethod: "slideDown", progressBar: "true"});
                $("#formUpload")[0].reset();
                $("#modalUpload").modal('hide');
                listData($("#tahun").val());
            }
        })
    });
})