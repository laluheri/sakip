$(document).ready(function() {
    $(".select2").select2();

    $("#tahun").change(function () {
        renderRekapEkenda();
    });

    function renderRekapEkenda(){
        $("body").loading('start');
        $.ajax({
            url: base_url + "/sakip/laporan/getrekapserapan",
            data: $.param({'tahun': $("#tahun").val()}),
            type: "post",
            success: function (responseData) {
                tableDetail.clear();
                tableDetail.rows.add( responseData ).draw();
                renderChart( responseData );
                $("body").loading('stop');
            },
            error: function (){
                $("body").loading('stop');
            }
        });
    }

    function renderChart(dataUnitKerja){
        var unit = [];
        var serapan = [];
        for(var i=0;i<dataUnitKerja.length;i++){
            unit.push(dataUnitKerja[i].unit);
            serapan.push(parseFloat(dataUnitKerja[i].serapan));
        }

        $("#rekap-container .chart").html("<div id='chartContainerDetail'></div>");
        var chartDetail = Highcharts.chart('chartContainerDetail', {
            chart: {
                height: 800,
            },
            credits: {
                enabled: false
            },
            title: {
                text: "Serapan Anggaran - " +  $("#tahun").val(),
                align: 'left'
            },
            xAxis: {
                categories: unit,
                labels: {
                    rotation: -20,
                }
            },
            yAxis: [{
                min: 0,
                title: {
                    text: '% Serapan'
                }
            }],
            tooltip: {
                shared: true
            },
            plotOptions: {
                series: {
                    animation: false,
                    dataSorting: {
                        enabled: true,
                    },
                    // pointPadding: 0.1,
                    type: "bar",
                    dataLabels: {
                        rotation: -20,
                        enabled: true
                    }
                }
            },
            series: [{
                type: 'bar',
                name: 'Serapan (%)',
                colorByPoint: true,
                data: serapan,
                dataLabels: {
                    rotation: 20,
                }
            }]
        });
    }

    var tableDetail = $("#rekap-container table").DataTable({
        data: [],
        order: [[3, 'desc']],
        columns: [
            {data: "unit"},
            {data: "pagu_anggaran", class: "text-right", render: function (data){
                return formatCurrency(data);
            }},
            {data: "realisasi_anggaran", class: "text-right", render: function (data){
                return formatCurrency(data);
            }},
            {data: "serapan", class: "text-center", render: function (data){
                return formatCurrency(data, ',', '.',  2);
            }}
        ],
        rowCallback: function (tr, row) {

        }
    });

    function formatCurrency(amount, decimalSeparator, thousandsSeparator, nDecimalDigits){
        var num = parseFloat( amount );
        decimalSeparator = decimalSeparator || ',';
        thousandsSeparator = thousandsSeparator || '.';
        nDecimalDigits = nDecimalDigits == null? 0 : nDecimalDigits;
        var fixed = num.toFixed(nDecimalDigits);
        var parts = new RegExp('^(-?\\d{1,3})((?:\\d{3})+)(\\.(\\d{' + nDecimalDigits + '}))?$').exec(fixed);
        if(parts){
            return parts[1] + parts[2].replace(/\d{3}/g, thousandsSeparator + '$&') + (parts[4] ? decimalSeparator + parts[4] : '');
        }else{
            return fixed.replace('.', decimalSeparator);
        }
    }

    $("#tahun").change();
});
