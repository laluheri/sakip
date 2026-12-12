$(function () {
    validateFoto = function(fileName){
        var file_array = fileName.split(".");
        var file_array1 = file_array[1].toLowerCase();
        if (file_array1 == 'jpeg' || file_array1 == 'jpg' || file_array1 == 'png')
        {
            return true;
        }
        else {
            Messenger().post({
                message: 'Upload gagal. Ekstensi tidak sesuai. Silakan upload ulang',
                type: 'error',
                showCloseButton: true
            });
        }
    };

    $('#formBiodata').submit(function(e) {
        e.preventDefault();
        var fileName= $('input[name="foto"]').val();
        var formData = new FormData($("#formBiodata")[0]);

        if(fileName) validateFoto(fileName);
        $.ajax({
            url: base_url+"kepegawaian/proses/simpanbiodata",
            type: "post",
            data: formData,
            contentType: false,
            processData: false,
            success: function (response) {
                var m= JSON.parse(response);
                if(m.type=='success') toastr.success("", m.message, {showMethod: "slideDown", progressBar: "true"});
                else toastr.error("", m.message, {showMethod: "slideDown", progressBar: "true"});
            }
        })
    });
});
