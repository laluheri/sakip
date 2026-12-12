$(document).ready(function (){
    $('#frmsetting').submit(function (e) {
        e.preventDefault();

        var formData = new FormData($("#frmsetting")[0]);

        $.ajax({
            url: base_url + "/module/master/simpan_setting_renstra",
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
            }
        });
    });

    $('#frmsettingkinerja').submit(function (e) {
        e.preventDefault();

        var formData = new FormData($("#frmsettingkinerja")[0]);

        $.ajax({
            url: base_url + "/module/master/simpan_setting_renstra",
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
            }
        });
    });
});