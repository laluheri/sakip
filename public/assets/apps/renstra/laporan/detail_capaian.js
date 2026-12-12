$(document).ready(function () {
    $(".select2").select2();
    $("#id_ik").on('change',function () {
        tabrekap();
    });

    $("#id_renstra").on('change',function () {
        $("#id_pegawai").val("").trigger('change');
        tabrekap();
    });

    $("#tahun").on('change',function () {
        $("#id_pegawai").val("").trigger('change');
        tabrekap();
    });

    $("#id_unit").on('change',function () {
        $("#id_ik").val("").trigger('change');
        tabrekap();
    });

    $("#id_daerah").on('change',function () {
        $("#id_pegawai").val("").trigger('change');
        tabrekap();
    });


    tabrekap = function () {
        progresschart('IT','chart-tujuan',$("#tahun").val(), 'Indikator Tujuan');
        progresschart('IK','chart-sasaran',$("#tahun").val(), 'Indikator Sasaran');
    }
    progresschart = function (kategori, element,tahun,judul) {
        var param = {
            tahun: $('#tahun').val(),
            id_unit: $('#id_unit').val(),
            id_daerah:$('#id_daerah').val(),
            id_renstra:$('#id_renstra').val(),
            kategori:kategori,
            with_parent: true
        };
        var t = '<h4>'+judul+'</h4>';
        var url = base_url + "/apps/gridrekapcapaian";
        var req = $.post(url, param).done(function (data) {

            if (data) {
                var i = 0;
                $.each(data, function (key, value) {
                    i++;
                    if(i % 2) var color = "primary";
                    else var color = "purple";

                    var link = '<a href="'+base_url+'/renstra/laporan/detail/'+value['id_detail_renstra']+'/'+value['id_unit']+'/'+value['id_daerah']+'/'+value['tahun']+'">'+value.kode_urut +'.'+ value.urut +'. '+ value.uraian+'</a>';
                    var capaian = parseFloat(parseFloat(value.realisasi_renstra/value.target_renstra) * 100).toFixed(2);
                    t += '<div>\n' +
                        '                                    <div class="pull-right"> <ul class="list-unstyled text-center">\n' +
                        '                                    <li class="col-xs-4">\n' +
                        '                                        <span class="text-normal text-main text-bold">'+parseFloat(value.target_renstra).toFixed(2)+'</span>\n' +
                        '                                        <p class="text-muted mar-no text-sm">target</p>\n' +
                        '                                    </li>\n' +
                        '                                    <li class="col-xs-8">\n' +
                        '                                        <span class="text-normal text-main text-bold">'+(capaian < 100?'<span class="text-danger"><i class="fa fa-arrow-down"></i> </span>':'') + ' ' +(value.realisasi_renstra?parseFloat(value.realisasi_renstra).toFixed(2):'-')+'</span>\n' +
                        '                                        <p class="text-muted mar-no text-sm">realisasi</p>\n' +
                        '                                    </li></div>' +
                        '                                    <p class="text-black text-bold">'+link+'</p>\n' +
                        '                                    <div class="progress progress-lg">\n' +
                        '                                        <div class="progress-bar progress-bar-striped progress-bar-'+color+'" style="width: '+capaian+'%;">\n' +
                        '                                            <span class="sr-only">'+capaian+'%</span><div class="progress-value">'+capaian+'%</div>\n' +
                        '                                        </div>\n' +
                        '                                    </div>\n' +
                        '                                </div>';
                });

                $("#"+element).html(t);
            }
        }).always(function () {

        });

    }

    tabrekap();
});