$(document).on('nifty.ready', function() {

    $(".select2").select2();
    $("#id_ik").on('change',function () {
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
        var pp = {
            tahun: $('#tahun').val(),
            id_unit: $('#id_unit').val(),
            id_daerah:$('#id_daerah').val(),
            id_renstra:$('#id_renstra').val(),
            kategori:'TJ',
            with_parent: 1
        };

        $('#id_ik').hide();

        var param = {
            tahun: $('#tahun').val(),
            id_unit: $('#id_unit').val(),
            id_daerah:$('#id_daerah').val(),
            id_renstra:$('#id_renstra').val(),
            //id_parent:$('#id_ik').val(),
            kategori:'IT',
            with_parent: true
        };

        //initSelect2Renstra($("#id_ik"),pp)

        var url = base_url + "/apps/gridrekapcapaian";


        var tahun=$("#tahun").val();
        var kategori='IT';
        var req = $.post(url, param).done(function (data) {

            if (data) progresschart(data, tahun,kategori);
        })
            .always(function () {

            });
    }
    progresschart = function(data,tahun,kategori){
        var t='';

        var i=0,flag=[], tujuan=[];
        for(var i = 0; i < data.length; i++) {
            if (flag[data[i].id_parent_detail_renstra]) continue;
            flag[data[i].id_parent_detail_renstra] = true;
            tujuan.push({'id_parent_detail_renstra': data[i].id_parent_detail_renstra, 'id_unit':data[i].id_unit, 'id_daerah':data[i].id_daerah, 'tahun':data[i].tahun});
        }
        $.each(tujuan, function (val, u) {
            t += '<div class="panel"><div class="panel-body" style="background-color: #e9eeef">';
            var linkp = '<a href="' + base_url + '/sakip/progress/rekap/' + u['id_parent_detail_renstra'] + '/' + u['id_unit'] + '/' + u['id_daerah'] + '/' + u['tahun'] + '" class="btn btn-primary mar-ver"><i class="demo-pli-coding icon-fw"></i> Selengkapnya</a>';
            $.each(data, function (key, value) {
                i++;
                if (value.is_min == 1) {
                    var color = "danger";
                } else {
                    if (i % 2) var color = "primary";
                    else var color = "purple";
                }

                var link = '<a href="' + base_url + '/sakip/progress/rekap/' + value['id_detail_renstra'] + '/' + value['id_unit'] + '/' + value['id_daerah'] + '/' + value['tahun'] + '">' + value.kode_urut + '.' + value.urut + '. ' + value.uraian + '</a>';

                if (value.is_min == 1) var capaian = parseFloat(parseFloat(value.target_renstra / value.realisasi_renstra) * 100).toFixed(2);
                else var capaian = parseFloat(parseFloat(value.realisasi_renstra / value.target_renstra) * 100).toFixed(2);
                if(u.id_parent_detail_renstra==value['id_parent_detail_renstra']) {
                    t += '<div style="padding:5px">\n' +
                        '                                    <div class="pull-right"> <ul class="list-unstyled text-center">\n' +
                        '                                    <li class="col-xs-4">\n' +
                        '                                        <span class="text-normal text-main text-bold">' + value.target_renstra + '</span>\n' +
                        '                                        <p class="text-muted mar-no text-sm">target</p>\n' +
                        '                                    </li>\n' +
                        '                                    <li class="col-xs-8">\n' +
                        '                                        <span class="text-normal text-main text-bold">' + (capaian < 100 ? '<span class="text-danger"><i class="fa fa-arrow-down"></i> </span>' : (capaian > 100 ? '<span class="text-success"><i class="fa fa-arrow-up"></i> </span>' : '')) + ' ' + (value.realisasi_renstra ? value.realisasi_renstra : '-') + '</span>\n' +
                        '                                        <p class="text-muted mar-no text-sm">realisasi</p>\n' +
                        '                                    </li></div>' +
                        '                                    <p class="text-black text-bold">' + link + ' ' + (value.is_min == 1 ? ' <small><i><span class="text-xs text-danger">*) minimum</span></i></small>' : '') + '</p>\n' +
                        '                                    <div class="progress progress-lg">\n' +
                        '                                        <div class="progress-bar progress-bar-striped progress-bar-' + color + '" style="width: ' + (capaian > 100 ? 100 : capaian) + '%;">\n' +
                        '                                            <span class="sr-only">' + capaian + '%</span><div class="progress-value">' + capaian + '%</div>\n' +
                        '                                        </div>\n' +
                        '                                    </div>\n' +
                        '                                </div>';
                }


            });
            t += '<span class="pull-right">' + linkp + '</span></div></div>';
        });

        $("#chart-container").html(t);
    }

    grafikdash = function(data,tahun,id_kategori){
        var a=[], b=[], target=[], realisasi=[],kategori=[];
        var chartSeriesData=[],flag=[],series=[],persen=[],jml=[];

        for(var i = 0; i < data.length; i++){
            var link = '<a href="'+base_url+'/laporan/detail/'+data[i].id_detail_renstra+'">'+data[i]['uraian']+'</a>';
            if( flag[data[i].uraian]) continue;
            flag[data[i].uraian] = true;
            kategori.push({'uraian':data[i]['uraian'], 'link':link});
        }

        for(var i = 0; i < kategori.length; i++) {
            a[i] = 0, b[i] = 0;
            if (data) {
                $.each(data, function (key, value) {
                    var link = '<a href="'+base_url+'/sakip/progress/rekap/'+value['id_parent_detail_renstra']+'/'+value['id_unit']+'/'+value['id_daerah']+'/'+value['tahun']+'">'+value['uraian']+'</a>';
                    if (kategori[i]['uraian'] == value['uraian']) {
                        //series.push(kategori[i]['link']);
                        if(value['realisasi_renstra'])  jml = parseFloat((parseFloat(value['realisasi_renstra'])/parseFloat(value['target_renstra']))*100).toFixed(2);
                        else jml=0;
                        series.push(link);

                        a[i] = (value['target_renstra']?100:0);
                        target.push(a[i]);

                        b[i] = parseFloat(jml);
                        realisasi.push(b[i]);
                    }
                });
            }
        }
        generatechart_bar('chart-container','',series,target,realisasi);
       
    }
    //tabrekap();
    generatechart = function(chart, judul, kategori,chartSeriesData) {
        $('#' + chart).highcharts({
            title: {
                text: judul,
                style: {
                    fontFamily: 'oswald',
                    fontSize: '20px'
                }
            },
            chart: {
                renderTo: 'container',
                type: 'bar',

            },
            plotOptions: {
                bar: {
                    dataLabels: {
                        enabled: false
                    },
                    stacking: 'normal',
                    /*colors: ['#FF530D', '#E82C0C', '#FF0000', '#E80C7A', '#E80C7A']*/
                }
            },
            legend: {
                enabled: false
            },
            xAxis: {
                categories: kategori,
                title: {
                    text: null
                },

                labels: {
                    style: {
                        fontTransform: 'uppercase',
                        fontWeight: 'normal',
                        color: ( // theme
                            Highcharts.defaultOptions.title.style &&
                            Highcharts.defaultOptions.title.style.color
                        ) || '#000'
                    },events: {
                        click: function() {
                            console.log(this)
                        }
                    }
                }
            },
            yAxis: {
                min: 0,
                title: {
                    text: '%',
                    align: 'high'
                },
                stackLabels: {
                    enabled: true,
                    style: {
                        fontWeight: 'bold',
                        color: ( // theme
                            Highcharts.defaultOptions.title.style &&
                            Highcharts.defaultOptions.title.style.color
                        ) || 'black'
                    }
                },
                labels: {
                    overflow: 'justify'
                }
            },
            series: [{
                type: 'bar',
                name: 'Persen',
                pointWidth: 40,
                data: chartSeriesData,
                dataLabels: {
                    enabled: false,
                    rotation: 0,
                    color: '#444',
                    align: 'center',
                    format: '{point.y:.2f}', // one decimal
                    y: 0
                },color: {
                    linearGradient: {
                        x1: 0,
                        x2: 0,
                        y1: 0,
                        y2: 1
                    },
                    stops: [
                        [0, '#003399'],
                        [1, '#ff66AA']
                    ]
                }
            }]
        },function(chart){

        });
    }

    generatechart_bar = function(chart, judul, kategori, target, realisasi,persen){
        $('#'+chart).highcharts({
            chart: {
                type: 'bar'
            },
            title: {
                text: 'Target & Realisasi'
            },

            xAxis: {
                categories: kategori,
                title: {
                    text: null
                },
                paddingWidth: 6,
                labels: {
                    style: {
                        fontWeight: 'bold',
                        color: ( // theme
                            Highcharts.defaultOptions.title.style &&
                            Highcharts.defaultOptions.title.style.color
                        ) || '#333333'
                    },
                    events: {
                        click: function() {
                            console.log(this)
                        }
                    }
                }
            },
            yAxis: {
                min: 0,
                title: {
                    text: '% Capaian',
                    align: 'high'
                },
                labels: {
                    overflow: 'justify'
                }
            },
            tooltip: {
                valueSuffix: ' '
            },
            plotOptions: {

                series: {
                    dataLabels: {
                        enabled:true,
                    },
                    events: {
                        legendItemClick: function() {
                            return false;
                        }
                    }
                }
            },

            credits: {
                enabled: false
            },
            series: [{
                name: 'Target',
                data: target,
                pointWidth: 28

            },{
                name: 'Realisasi',
                data: realisasi,
                pointWidth: 28,
                /*dataLabels: {
                  enabled: false,
                  rotation: 0,
                  color: '#000',
                  align: 'center',
                  format: '{point.y:.2f}', // one decimal
                  y: 0
                },*/
                color: {
                    linearGradient: {
                        x1: 0,
                        x2: 0,
                        y1: 0,
                        y2: 1
                    },
                    stops: [
                        [0, '#003399'],
                        [1, '#ff66AA']
                    ]
                }
            }],
            responsive: {
                rules: [{
                    condition: {
                        maxWidth: 500
                    },
                    chartOptions: {
                        navigator: {
                            enabled: false
                        }
                    }
                }]
            }
        });
    }

});
