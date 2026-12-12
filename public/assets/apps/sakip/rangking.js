$(document).ready(function(){
    $(".select2").select2();

    var param = {
        kategori :'VS',
        id_unit:$("#id_pemda").val(),
        id_daerah:1
    }

    renstraaktifrencanas(param);
    tabsakip = function(){

        $("#contentData").html("");
        $("#contentDetail").html("");

        var id_unit = $("#id_unit").val();
        var id_renstra = $("#id_renstra").val();
        var tahun = $("#tahun").val();
        var jenis_rangking = $("#jenis_rangking").val();
        var id_unit_hash = $("#id_unit_hash").val();


        //initSelect2Renstra($("#id_ik"),pp)

        var url = base_url + "/sakip/laporan/gridrangking?id_renstra="+id_renstra+"&tahun="+tahun+"&id_unit_hash="+ id_unit_hash;
        $("body").loading('start');
        $.ajax({
            url: url,
            type: 'get',
            processData: false,
            contentType: false,
            success: function (data) {
                $("body").loading('stop');
                if(data) {
                   templateData(data, jenis_rangking);
                   if(id_unit_hash!='') templateProgres(data, jenis_rangking);
                }
            }
        })

    }

    $("#tahun").change(function (){
        tabsakip();
    });

    $("#id_unit").change(function (){
        tabsakip();
    });
    $("#jenis_rangking").change(function (){
        tabsakip();
    })


    GetSortOrder=function(prop) {
        return function(a, b) {
            if (a[prop] > b[prop]) {
                return 1;
            } else if (a[prop] < b[prop]) {
                return -1;
            }
            return 0;
        }
    }
    
    refreshRaport = function(){
        $("#id_unit_hash").val("");
        $("#contentInfo").html("");
        $("#progress-aspek").html("");
        location.href=base_url+'/sakip/laporan/rangking/'+$("#tahun").val();
    }
    
    templateProgres=function(row,jenis_rangking){
        var template = '<input type="button" class="btn btn-primary" value="Lihat Semua OPD" onclick="refreshRaport()">';

        $("#contentInfo").html(template);
        
        var s='';
        var colors = ['progress-bar-danger','progress-bar-primary','progress-bar-success','progress-bar-warning','progress-bar-info','progress-bar-danger'];
        $.each(row, function (key, value) {

            var persen = parseFloat(value.rata_outcome/100) * 100;
            var kurang = parseFloat(100-parseFloat(value.rata_outcome));
            if(kurang > 0 && value.rata_outcome > 100) var str='-';
            else var str='';

            /*s += '<div class="col-xl-6 col-md-6"><span class="progress-title text-uppercase text-black"><b>Outcome</b></span><br>' +
                '<span class="f-w-700 text-small">'+value.rata_outcome+' <span class="text-small text-c-red">('+str+' '+kurang.toFixed(2)+' <small>dari </small>100)</span></span>\n' +
                '            <div class="progress">' +
                '                   <div class="progress-bar '+colors[0] +' progress-bar-striped" style="width: '+persen.toFixed(2)+'%;">' +
                '                   <div class="progress-value" '+(persen.toFixed(0)==0?'style="right:-35px!important"':'')+'>'+persen.toFixed(2)+'%</div>' +
                '                    </div>' +
                '                    </div>' +
                '</div>';*/
            var persen = parseFloat(value.rata_ultimate/100) * 100;
            var kurang = parseFloat(100-parseFloat(value.rata_ultimate));
            if(kurang > 0 && value.rata_outcome > 100) var str='-';
            else var str='';

            s += '<div class="col-xl-6 col-md-6"><span class="progress-title text-uppercase text-black"><b>Outcome Ultimate</b></span><br>' +
                '<span class="f-w-700 text-small">'+value.rata_ultimate+' <span class="text-small text-c-red">('+str+' '+kurang.toFixed(2)+' <small>dari </small>100)</span></span>\n' +
                '            <div class="progress">' +
                '                   <div class="progress-bar '+colors[4] +' progress-bar-striped" style="width: '+persen.toFixed(2)+'%;">' +
                '                   <div class="progress-value" '+(persen.toFixed(0)==0?'style="right:-35px!important"':'')+'>'+persen.toFixed(2)+'%</div>' +
                '                    </div>' +
                '                    </div>' +
                '</div>';

            var persen = parseFloat(value.rata_inter/100) * 100;
            var kurang = parseFloat(100-parseFloat(value.rata_inter));
            if(kurang > 0 && value.rata_outcome > 100) var str='-';
            else var str='';

            s += '<div class="col-xl-6 col-md-6"><span class="progress-title text-uppercase text-black"><b>Outcome Intermediate</b></span><br>' +
                '<span class="f-w-700 text-small">'+value.rata_inter+' <span class="text-small text-c-red">('+str+' '+kurang.toFixed(2)+' <small>dari </small>100)</span></span>\n' +
                '            <div class="progress">' +
                '                   <div class="progress-bar '+colors[5] +' progress-bar-striped" style="width: '+persen.toFixed(2)+'%;">' +
                '                   <div class="progress-value" '+(persen.toFixed(0)==0?'style="right:-35px!important"':'')+'>'+persen.toFixed(2)+'%</div>' +
                '                    </div>' +
                '                    </div>' +
                '</div>';

            var persen = parseFloat(value.rata_immediate/100) * 100;
            var kurang = parseFloat(100-parseFloat(value.rata_immediate));
            if(kurang > 0 && value.rata_outcome > 100) var str='-';
            else var str='';

            s += '<div class="col-xl-6 col-md-6"><span class="progress-title text-uppercase text-black"><b>Outcome Immediate</b></span><br>' +
                '<span class="f-w-700 text-small">'+value.rata_immediate+' <span class="text-small text-c-red">('+str+' '+kurang.toFixed(2)+' <small>dari </small>100)</span></span>\n' +
                '            <div class="progress">' +
                '                   <div class="progress-bar '+colors[6] +' progress-bar-striped" style="width: '+persen.toFixed(2)+'%;">' +
                '                   <div class="progress-value" '+(persen.toFixed(0)==0?'style="right:-35px!important"':'')+'>'+persen.toFixed(2)+'%</div>' +
                '                    </div>' +
                '                    </div>' +
                '</div>';

            var persen = parseFloat(value.rata_kinerja/100) * 100;
            var kurang = parseFloat(100-parseFloat(value.rata_kinerja));
            if(kurang > 0 && value.rata_outcome > 100) var str='-';
            else var str='';

            s += '<div class="col-xl-6 col-md-6"><span class="progress-title text-uppercase text-black"><b>Kinerja</b></span><br>' +
                '<span class="f-w-700 text-small">'+value.rata_kinerja+' <span class="text-small text-c-red">('+str+' '+kurang.toFixed(2)+' <small>dari </small>100)</span></span>\n' +
                '            <div class="progress">' +
                '                   <div class="progress-bar '+colors[1] +' progress-bar-striped" style="width: '+persen.toFixed(2)+'%;">' +
                '                   <div class="progress-value" '+(persen.toFixed(0)==0?'style="right:-35px!important"':'')+'>'+persen.toFixed(2)+'%</div>' +
                '                    </div>' +
                '                    </div>' +
                '</div>';

            var persen = parseFloat(value.rata_fisik/100) * 100;
            var kurang = parseFloat(100-parseFloat(value.rata_fisik));
            if(kurang > 0 && value.rata_outcome > 100) var str='-';
            else var str='';

            s += '<div class="col-xl-6 col-md-6"><span class="progress-title text-uppercase text-black"><b>Fisik</b></span><br>' +
                '<span class="f-w-700 text-small">'+value.rata_fisik+' <span class="text-small text-c-red">('+str+' '+kurang.toFixed(2)+' <small>dari </small>100)</span></span>\n' +
                '            <div class="progress">' +
                '                   <div class="progress-bar '+colors[2] +' progress-bar-striped" style="width: '+persen.toFixed(2)+'%;">' +
                '                   <div class="progress-value" '+(persen.toFixed(0)==0?'style="right:-35px!important"':'')+'>'+persen.toFixed(2)+'%</div>' +
                '                    </div>' +
                '                    </div>' +
                '</div>';

            var persen = parseFloat(value.rata_kas/100) * 100;
            var kurang = parseFloat(100-parseFloat(value.rata_kas));
            if(kurang > 0 && value.rata_kas > 100) var str='-';
            else var str='';

            s += '<div class="col-xl-6 col-md-6"><span class="progress-title text-uppercase text-black"><b>Kas</b></span><br>' +
                '<span class="f-w-700 text-small">'+value.rata_kas+' <span class="text-small text-c-red">('+str+' '+kurang.toFixed(2)+' <small>dari </small>100)</span></span>\n' +
                '            <div class="progress">' +
                '                   <div class="progress-bar '+colors[3] +' progress-bar-striped" style="width: '+persen.toFixed(2)+'%;">' +
                '                   <div class="progress-value" '+(persen.toFixed(0)==0?'style="right:-35px!important"':'')+'>'+persen.toFixed(2)+'%</div>' +
                '                    </div>' +
                '                    </div>' +
                '</div>';

        });
        $("#progress-aspek").html(s);
    }

    templateData = function (row, jenis_rangking){
        var template ='';
        var judul = 'Rangking OPD';
        template += '<h4>Rangking OPD</h4>';
        template += '<table class="table table-condensed table-responsive" id="tb-sakip" width="100%"><thead>' +
            '<tr>' +
            '<th>OPD</th>';
       // if(jenis_rangking=='umum' || jenis_rangking=='outcome') template += '<th>Rata Outcome</th>';
        if(jenis_rangking=='umum' || jenis_rangking=='kinerja') template += '<th>Rata Kinerja</th>';
       // if(jenis_rangking=='umum' || jenis_rangking=='fisik') template += '<th>Rata Fisik</th>';
       // if(jenis_rangking=='umum' || jenis_rangking=='kas') template += '<th>Rata Kas</th>';
        if(jenis_rangking=='umum' || jenis_rangking=='ultimate') template += '<th>Rata Outcome Ultimate</th>';
        if(jenis_rangking=='umum' || jenis_rangking=='inter') template += '<th>Rata Outcome Intermediate</th>';
        if(jenis_rangking=='umum' || jenis_rangking=='immediate') template += '<th>Rata Outcome Immediate</th>';
        if(jenis_rangking=='umum') template += '<th>Total Rata</th>';
            template +='</tr></thead><tbody>';
        var i=0;
        $.each(row, function (key, value) {
            i++;
                template += '<tr>' +
                    '<td>' + value.unit + '</td>';
           // if(jenis_rangking=='umum' || jenis_rangking=='outcome') template +='<td align="center">' + parseFloat(value.rata_outcome).toFixed(2) + '</td>';
            if(jenis_rangking=='umum' || jenis_rangking=='kinerja') template +='<td align="center">' + parseFloat(value.rata_kinerja).toFixed(2) + '</td>';
           // if(jenis_rangking=='umum' || jenis_rangking=='fisik') template +='<td align="center">' + parseFloat(value.rata_fisik).toFixed(2) + '</td>';
           // if(jenis_rangking=='umum' || jenis_rangking=='kas') template +='<td align="center">' + parseFloat(value.rata_kas).toFixed(2) + '</td>';
            if(jenis_rangking=='umum' || jenis_rangking=='ultimate') template +='<td align="center">' + parseFloat(value.rata_ultimate).toFixed(2) + '</td>';
            if(jenis_rangking=='umum' || jenis_rangking=='inter') template +='<td align="center">' + parseFloat(value.rata_inter).toFixed(2) + '</td>';
            if(jenis_rangking=='umum' || jenis_rangking=='immediate') template +='<td align="center">' + parseFloat(value.rata_immediate).toFixed(2) + '</td>';
            if(jenis_rangking=='umum') template +='<td class="text-black text-bold" align="center">' + parseFloat(value.total_rata).toFixed(2) + '</td>';
            template +='</tr>';
        })
        // })
        template +='</tbody>';
        template += '</table>';
        $("#contentDetail").html(template);
        generatechart('contentData',judul, row, jenis_rangking);

        if(jenis_rangking=='umum') {
            var oTable = $('#tb-sakip').DataTable({
                dom: 'Bfl<"header">rtip',
                responsive: false,
                pageLength: 50,
                scrollX: true,
                order: [[7, 'desc']],
                "columnDefs": [{
                    "targets": 'no-sort',
                    "orderable": false
                }],
                buttons: ['print', 'excelHtml5', 'pdfHtml5'],
                "footerCallback": function (row, data, start, end, display) {
                }
            });
        }else{
            var oTable = $('#tb-sakip').DataTable({
                dom: 'Bfl<"header">rtip',
                responsive: false,
                pageLength: 50,
                scrollX: true,
                order: [[1, 'desc']],
                "columnDefs": [{
                    "targets": 'no-sort',
                    "orderable": false
                }],
                buttons: ['print', 'excelHtml5', 'pdfHtml5'],
                "footerCallback": function (row, data, start, end, display) {
                }
            });
        }


    }

    generatechart = function(chart, judul,data, jenis_rangking){
        var flags = [], unit = [];

        var data_r = [];
        var chartSeriesData = [];
        var chartSeriesColor = [];
        var chartSeries = [], chartUnit=[];
        if (data) {
            var j = 0;
            data.sort((a, b) => {
               if (jenis_rangking=='umum') return b.total_rata-a.total_rata; // descending
                //if (jenis_rangking=='outcome') return b.rata_outcome-a.rata_outcome; // descending
                if (jenis_rangking=='kinerja') return b.rata_kinerja-a.rata_kinerja; // descending
                if (jenis_rangking=='fisik') return b.rata_fisik-a.rata_fisik; // descending
                if (jenis_rangking=='kas') return b.rata_kas-a.rata_kas; // descending
                if (jenis_rangking=='ultimate') return b.rata_ultimate-a.rata_ultimate; // descending
                if (jenis_rangking=='inter') return b.rata_inter-a.rata_inter; // descending
                if (jenis_rangking=='immediate') return b.rata_immediate-a.rata_immediate; // descending
            })

            for (var i = 0; i < data.length; i++) {
                if (flags[data[i].unit.toUpperCase()]) continue;
                flags[data[i].unit.toUpperCase()] = true;
                unit.push(data[i]['unit'].toUpperCase());
            }

            $.each(data, function (key, value) {
                j++;
                if (j == 1) var color = '#FF530D';
                else var color = '#333333';
                var l = value['unit'];
                if (jenis_rangking=='umum') value['total_rata'] = value['total_rata'];
               // if (jenis_rangking=='outcome') value['total_rata'] = value['rata_outcome'];
                if (jenis_rangking=='kinerja') value['total_rata'] = value['rata_kinerja'];
                if (jenis_rangking=='fisik') value['total_rata'] = value['rata_fisik'];
                if (jenis_rangking=='kas') value['total_rata'] = value['rata_kas'];
                if (jenis_rangking=='ultimate') value['total_rata'] = value['rata_ultimate'];
                if (jenis_rangking=='inter') value['total_rata'] = value['rata_inter'];
                if (jenis_rangking=='immediate') value['total_rata'] = value['rata_immediate'];

                var u = '<a href="'+base_url +'/sakip/laporan/rangking/'+$("#tahun").val()+'/'+value['id_unit_hash']+'">'+value['unit'].toUpperCase()+'</a>';
                var l = value['unit'].toUpperCase();
                data_r.push({
                    y: value['total_rata'],
                    label: l,
                    colors: color
                });
                var seriesColor = color;
                var series = [l, parseFloat(value['total_rata'])];
                chartSeriesData.push(series);
                chartSeriesColor.push(color);
                chartUnit.push(u);
            });
        }

        $('#'+chart).highcharts({
            title:{
                text:''
            },
            chart: {
                renderTo: 'container',
                type: 'bar',
                backgroundColor: '#fff',
                events: {
                    load: function() {
                        let categoryHeight = 35;
                        this.update({
                            chart: {
                                height: categoryHeight * this.pointCount + (this.chartHeight - this.plotHeight)
                            }
                        })
                    }
                }
            },
            plotOptions: {
                bar: {
                    dataLabels: {
                        enabled: false
                    },
                    stacking: 'normal',
                    /*colors: ['#FF530D', '#E82C0C', '#FF0000', '#E80C7A', '#E80C7A']*/
                },
                series: {
                    dataLabels: {
                        enabled:false,
                    },
                    events: {
                        legendItemClick: function() {
                            return false;
                        }
                    }
                }
            },
            xAxis: {
                categories: chartUnit,
                title: {
                    text: null
                },
                crosshair : true,
                gridLineWidth: 18,
                paddingWidth: 6,
                labels: {
                    style: {
                        fontWeight: 'bold',
                        color: ( // theme
                            Highcharts.defaultOptions.title.style &&
                            Highcharts.defaultOptions.title.style.color
                        ) || '#333333'
                    }
                }

            },
            yAxis: {
                min: 0,
                title: {
                    text: '',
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
                name: 'Nilai',
                pointWidth: 28,
                data:chartSeriesData,
                dataLabels: {
                    enabled: false,
                    rotation: 0,
                    color: '#000',
                    align: 'center',
                    format: '{point.y:.2f}', // one decimal
                    y: 0
                },
                color: {
                    linearGradient: {
                        x1: 0,
                        x2: 0,
                        y1: 0,
                        y2: 1
                    },
                    stops: [
                        [0, '#fe6d33'],
                        [1, '#ab47bc']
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

    currencyFormat = function(n, curr){
        if(n){
            /*return curr + n.replace(/./g, function(c, i, a) {
                 return i > 0 && c !== "." && (a.length - i) % 3 === 0 ? "," + c : c;
             });*/
            return curr + parseInt(n).toString().replace(/(\d)(?=(\d{3})+(?!\d))/g, "$1.")
        }else{
            return 'Rp. 0';
        }
    }
})