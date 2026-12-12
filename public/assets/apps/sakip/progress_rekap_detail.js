$(document).ready(function () {
    $(".select2").select2();
    var pending = {};
    var root = base_url.replace(/\/$/, '');
    $("#id_ik").on('change',function () {
        tabrekap();
    });

    $("#id_renstra").on('change',function () {
        var period = this.selectedOptions[0].dataset;
        var years = document.getElementById('tahun');
        var start = Number(period.start);
        var end = Number(period.end);
        var selectedYear = Math.max(start, Math.min(Number(years.value), end));
        years.options.length = 0;
        for (var year = start; year <= end; year++) {
            years.add(new Option(year, year, false, year === selectedYear));
        }
        $(years).trigger('change.select2');
        tabrekap();
    });

    $("#tahun").on('change',function () {
        $("#id_pegawai").val("").trigger('change');
        tabrekap();
    });

    $("#id_unit").on('change',function () {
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
        var container = $("#" + element);
        var t = '<h4>' + judul + '</h4>';
        if (pending[element]) pending[element].abort();
        if (!param.id_unit) {
            container.html(t + '<p>Pilih perangkat daerah untuk melihat capaian.</p>');
            return;
        }
        container.html(t + '<p role="status">Memuat capaian…</p>');
        pending[element] = $.post(root + "/apps/gridrekapcapaian", param).done(function (data) {

            if (Array.isArray(data) && data.length) {
                var i = 0;
                $.each(data, function (key, value) {
                    i++;
                    if(value.is_min==1){
                        var color = "danger";
                    }else {
                        if (i % 2) var color = "primary";
                        else var color = "purple";
                    }


                    var label = $('<div>').text(value.kode_urut + '.' + value.urut + '. ' + value.uraian).html();
                    if(param.id_unit === 'P010' && value.kategori === 'IK'){
                        var link = '<span>' + label + '</span>';
                    }else{
                        var path = [value.id_detail_renstra, value.id_unit, value.id_daerah, value.tahun].map(encodeURIComponent).join('/');
                        var link = '<a href="' + root + '/sakip/progress/rekap/' + path + '">' + label + '</a>';
                    }

                    var target = parseFloat(value.target_renstra);
                    var actual = parseFloat(value.realisasi_renstra);
                    var ratio = value.is_min == 1 ? target / actual : actual / target;
                    var capaian = Number.isFinite(ratio) ? (ratio * 100).toFixed(2) : null;
                    t += '<div>\n' +
                        '                                    <div class="pull-right"> <ul class="list-unstyled text-center">\n' +
                        '                                    <li class="col-xs-4">\n' +
                        '                                        <span class="text-normal text-main text-bold">'+(Number.isFinite(target) ? target.toFixed(2) : '-')+'</span>\n' +
                        '                                        <p class="text-muted mar-no text-sm">target</p>\n' +
                        '                                    </li>\n' +
                        '                                    <li class="col-xs-8">\n' +
                        '                                        <span class="text-normal text-main text-bold">'+(capaian !== null && capaian < 100?'<span class="text-danger"><i class="fa fa-arrow-down"></i> </span>':'') + ' ' +(Number.isFinite(actual) ? actual.toFixed(2) : '-')+'</span>\n' +
                        '                                        <p class="text-muted mar-no text-sm">realisasi</p>\n' +
                        '                                    </li></div>' +
                        '                                    <p class="text-black text-bold">'+link+'</p>\n' +
                        '                                    <div class="progress progress-lg">\n' +
                        '                                        <div class="progress-bar progress-bar-striped progress-bar-'+color+'" style="width: '+Math.max(0, Math.min(100, capaian))+'%;">\n' +
                        '                                            <span class="sr-only">'+(capaian === null ? 'Belum tersedia' : capaian + '%')+'</span><div class="progress-value">'+(capaian === null ? '–' : capaian + '%')+'</div>\n' +
                        '                                        </div>\n' +
                        '                                    </div>\n' +
                        '                                </div>';
                });

                container.html(t);
            } else if (Array.isArray(data)) {
                container.html(t + '<p>Belum ada data untuk pilihan ini.</p>');
            } else {
                container.html(t + '<p role="alert">Capaian gagal dimuat. Muat ulang halaman atau masuk kembali.</p>');
            }
        }).fail(function (_, status) {
            if (status !== 'abort') {
                container.html(t + '<p role="alert">Capaian gagal dimuat. Muat ulang halaman atau masuk kembali.</p>');
            }
        });

    }

    tabrekap();
});
