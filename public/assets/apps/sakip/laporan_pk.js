$(document).ready(function () {
    $("#formFilter").submit(function (e){
        e.preventDefault();
        $("#doc_container").empty();
        $("#formFilter button").prop("disabled", true);
        $.ajax({
            url: base_url + "/sakip/laporan/generate_pk",
            type: "post",
            data: $("#formFilter").serialize(),
            success: function(response){
                if(response.status){
                    $.toast({text:  "Generate Berhasil", icon: 'success'});
                    if(response.url) {
                        $("#doc_container").html("<iframe src='https://view.officeapps.live.com/op/embed.aspx?src="+response.url+"' width='100%' height='800px' frameborder='0'>This is an embedded <a target='_blank' href='http://office.com'>Microsoft Office</a> document, powered by <a target='_blank' href='http://office.com/webapps'>Office Online</a>.</iframe>");
                    }
                }else{
                    $.toast({text:  "Generate Gagal", icon: 'error'});
                }
            },
            complete: function(){
                $("#formFilter button").prop("disabled", false);
            }
        });
    });
});
