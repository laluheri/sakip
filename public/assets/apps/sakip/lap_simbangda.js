$(document).ready(function(){
    $(".select2").select2();
    tabrekap = function(){
        $("#contentData").html("");
        $("#contentDetail").html("");

        var kategori = $("#kategori").val();
        var bulan = $("#cmbbulan").val();
        var tahun = $("#cmbtahun").val();
        var tanggal = $("#cmbtanggal").val();
        var unit = $("#id_unit").val();

        var param = {
            tahun: $('#cmbtahun').val(),
            bulan: $('#cmbbulan').val(),
            tanggal: $('#cmbtanggal').val(),
            kategori:kategori
        };

        //initSelect2Renstra($("#id_ik"),pp)

        if(kategori=='target') var url = base_url + "/sakip/laporan/getsimbangda?kategori="+kategori+"&bulan="+bulan+"&tahun="+tahun+"&id_tmp="+unit;
        else var url = base_url + "/sakip/laporan/getsimbangda?kategori="+kategori+"&bulan="+bulan+"&tahun="+tahun+"&tanggal="+tanggal;

        if((kategori=='target' && unit) || (kategori!='target')) {
            $("body").loading('start');
            $.ajax({
                url: url,
                type: 'get',
                processData: false,
                contentType: false,
                success: function (data) {
                    $("body").loading('stop');
                    if (data) {
                        templateData(data, data.result, kategori);
                    }
                }
            })
        }

    }

    tabrekap();

    $("#cmbtahun").change(function (){
        tabrekap();
    });

    $("#cmbbulan").change(function (){
        tabrekap();
    });

    $("#cmbtanggal").change(function (){
        tabrekap();
    });

    $("#id_unit").change(function (){
        tabrekap();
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
    templateData = function (all,row,kategori){
        if(kategori=='fisik' || kategori=='keuangan') {
            var target = [], realisasi = [];
            var template ='', templatetarget='',templaterealisasi='';
            template += '<table class="table">' +
                '<thead><tr>' +
                '<th></th><th>Jan</th>' +
                '<th>Feb</th>' +
                '<th>Mar</th>' +
                '<th>Apr</th>' +
                '<th>Mei</th>' +
                '<th>Jun</th>' +
                '<th>Jul</th>' +
                '<th>Aug</th>' +
                '<th>Sep</th>' +
                '<th>Okt</th>' +
                '<th>Nov</th>' +
                '<th>Dec</th>' +
                '</tr></thead>';
            template += '<tr><td class="text-black text-bold">Target</td>'
            for (var i = 1; i < 13; i++) {

                if(kategori=='keuangan') {
                    $.each(row.data_target_keuangan, function (key, value) {
                        if (i == value.bulan_angka) {
                            target.push(parseFloat(value.target_keuangan));

                            if(i < 12) templatetarget += '<td>'+parseFloat(value.target_keuangan)+'</td>';
                            else templatetarget += '<td>'+parseFloat(value.target_keuangan)+'</td></tr><tr><td class="text-black text-bold">Realisasi</td>';
                        }
                    })

                    $.each(row.data_realisasi_keuangan, function (key, value) {
                        if (i == value.bulan_angka) {
                            realisasi.push(parseFloat(value.realisasi_keuangan));
                            if(i < 12) templaterealisasi += '<td>'+parseFloat(value.realisasi_keuangan)+'</td>';
                            else templaterealisasi += '<td>'+parseFloat(value.realisasi_keuangan)+'</td></tr>';
                        }
                    })

                    var judul = 'Data Realisasi Keuangan (Rekap Kota)';
                }else{
                    $.each(row.data_target_fisik, function (key, value) {
                        if (i == value.bulan_angka) {
                            target.push(parseFloat(value.target_fisik));
                            if(i < 12) templatetarget += '<td>'+parseFloat(value.target_fisik)+'</td>';
                            else templatetarget += '<td>'+parseFloat(value.target_fisik)+'</td></tr><tr><td class="text-black text-bold">Realisasi</td>';
                        }
                    })
                    $.each(row.data_realisasi_fisik, function (key, value) {
                        if (i == value.bulan_angka) {
                            realisasi.push(parseFloat(value.realisasi_fisik));
                            if(i < 12) templaterealisasi += '<td>'+parseFloat(value.realisasi_fisik)+'</td>';
                            else templaterealisasi += '<td>'+parseFloat(value.realisasi_fisik)+'</td></tr>';
                        }
                    })
                    var judul = 'Data Realisasi Fisik (Rekap Kota)';
                }

            }
            template += templatetarget;
            template += templaterealisasi;
            template += '</table>';
            $("#contentDetail").html(template);

            generatechart('contentData',judul, target, realisasi);
        }else{
            if(kategori=='zoning'){
                var template ='', kkeu=0, mkeu=0,hkeu=0, kfisik=0, mfisik=0, hfisik=0,keuangan_persen=0;

                $.each(row.data, function (key, value) {
                    if(value.warna_keuangan_persen=='kuning') kkeu++;
                    if(value.warna_keuangan_persen=='merah') mkeu++;
                    if(value.warna_keuangan_persen=='hijau') hkeu++;

                    if(value.warna_fisik_persen=='kuning') kfisik++;
                    if(value.warna_fisik_persen=='merah') mfisik++;
                    if(value.warna_fisik_persen=='hijau') hfisik++;
                    keuangan_persen = parseFloat(keuangan_persen) + parseFloat(value.keuangan_persen);
                });

                template += '<h4>Progress Fisik per OPD tahun '+$("#cmbtahun").val()+'</h4>';
                template += '<table class="table"><tr><th>Zona</th><th>Kriteria</th><th>Jumlah OPD</th></tr>' +
                    '<tr><td class="bg-success">&nbsp;</td><td>Melebihi target kota (> '+all.result.summary_target_fisik_persen+'% )</td><td class="text-black">'+hfisik+'</td> </tr>' +
                    '<tr><td class="bg-warning">&nbsp;</td> <td>Di antara target kota dan rata-rata kota ('+all.result.summary_target_fisik_persen+'% > x >'+all.result.summary_realisasi_fisik_persen+'%)</td><td class="text-black">'+kfisik+'</td></tr>' +
                    '<tr><td class="bg-danger">&nbsp;</td> <td>Di bawah rata-rata kota (< '+all.result.summary_realisasi_fisik_persen+'% )</td><td class="text-black">'+mfisik+'</td></tr>' +
                    '</table>';

                template += '<h4>Progress Keuangan per OPD tahun '+$("#cmbtahun").val()+'</h4>';
                template += '<table class="table"><tr><th>Zona</th><th>Kriteria</th><th>Jumlah OPD</th></tr>' +
                    '<tr><td class="bg-success">&nbsp;</td><td>Melebihi target kota (> '+all.result.summary_target_fisik_persen+'% )</td><td class="text-black">'+hkeu+'</td> </tr>' +
                    '<tr><td class="bg-warning">&nbsp;</td> <td>Di antara target kota dan rata-rata kota ('+all.result.summary_target_fisik_persen+'% > x >'+all.result.summary_keuangan_persen+'%)</td><td class="text-black">'+kkeu+'</td></tr>' +
                    '<tr><td class="bg-danger">&nbsp;</td> <td>Di bawah rata-rata kota (<'+all.result.summary_keuangan_persen+'% )</td><td class="text-black">'+mkeu+'</td></tr>' +
                    '</table>';

                template += '<h4>Zoning Realisasi Fisik dan Keuangan</h4>';
                template += '<table class="table table-condensed table-responsive" id="tb-sakip" width="100%"><thead>' +
                    '<tr><th rowspan="2">Rangking</th>' +
                    '<th rowspan="2">OPD</th>' +
                    '<th rowspan="2">Pagu</th>' +
                    '<th colspan="2">Keuangan</th> ' +
                    '<th colspan="2">Fisik</th> ' +
                    '<th rowspan="2">Progres Keuangan</th> ' +
                    '<th rowspan="2">Progres Fisik</th> ' +
                    '</tr><tr><th>Rp</th><th>%</th><th>Target</th><th>%</th></tr></thead><tbody>';
                var i=0;
                row.data.sort((a, b) => {
                    if(keuangan_persen > 0) return b.keuangan_persen-a.keuangan_persen; // descending
                    else return b.target_fisik_persen-a.target_fisik_persen;
                })
                $.each(row.data, function (key, value) {
                        i++;
                        if(value.warna_keuangan_persen=='kuning') value.warna_keuangan_persen='bg-warning text-black';
                       else if(value.warna_keuangan_persen=='merah') value.warna_keuangan_persen='bg-danger text-white';
                       else if(value.warna_keuangan_persen=='hijau') value.warna_keuangan_persen='bg-success text-black';

                        if(value.warna_fisik_persen=='kuning') value.warna_fisik_persen='bg-warning text-black';
                        else if(value.warna_fisik_persen=='merah') value.warna_fisik_persen='bg-danger text-white';
                        else if(value.warna_fisik_persen=='hijau') value.warna_fisik_persen='bg-success text-black';
                        template += '<tr>' +
                            '<td class="text-black text-bold" align="center">' + i + '</td>' +
                            '<td>' + value.opd + '</td>' +
                            '<td align="right">' +  currency(value.pagu_rp, { symbol : 'Rp. ', separator: '.', precision:0 }).format() + '</td>' +
                            '<td align="right">' + currency(value.keuangan_rp, { symbol : 'Rp. ', separator: '.', precision:0 }).format() + '</td>' +
                            '<td class="' + value.warna_keuangan_persen + '" align="center">' + value.keuangan_persen + '</td>' +
                            '<td align="center">' + value.target_fisik_persen + '</td>' +
                            '<td class="' + value.warna_fisik_persen + '" align="center">' + value.realisasi_fisik_persen + '</td>' +
                            '<td align="center">' + value.progres_keuangan + '</td>' +
                            '<td align="center">' + value.progres_fisik + '</td>' +
                            '</tr>';
                    })
               // })
                template +='</tbody>';
                template += '</table>';
                $("#contentData").html(template);

                var oTable = $('#tb-sakip').DataTable({
                    dom: 'Bfl<"header">rtip',
                    responsive: false,
                    pageLength: 50,
                    scrollX : true,
                    "order": [4,'desc'],
                    "columnDefs": [{
                        "targets"  : 'no-sort',
                        "orderable": false
                    }],
                    buttons: ['print', 'excelHtml5', 'pdfHtml5'],
                    "footerCallback": function (row, data, start, end, display) {
                    }
                });
            }
            if(kategori=='all'){
                var template ='';
                template += '<h4>Zoning Realisasi Fisik dan Keuangan</h4>';
                template += '<table class="table table-condensed table-responsive" id="tb-sakip" width="100%"><thead>' +
                    '<tr>' +
                    '<th rowspan="2">OPD</th>' +
                    '<th rowspan="2">Urusan</th>' +
                    '<th rowspan="2">Program</th>' +
                    '<th rowspan="2">Kegiatan</th>' +
                    '<th rowspan="2">Subkegiatan</th>' +
                    '<th rowspan="2">Pagu</th>' +
                    '<th colspan="2">Keuangan</th> ' +
                    '<th colspan="2">Fisik</th> ' +
                    '</tr><tr><th>Rp</th><th>%</th><th>Target</th><th>%</th></tr></thead><tbody>';
                var i=0;
                $.each(all.data_realisasi_fisik_keuangan, function (key, value) {
                    i++;
                    if(value.kd_sub_unit == $("#id_unit").val() || $("#id_unit").val()=='') {
                        template += '<tr>' +
                            '<td>' + value.nama_sub_unit + '</td>' +
                            '<td>' + value.nama_urusan + '</td>' +
                            '<td>' + value.nama_program + '</td>' +
                            '<td>' + value.nama_kegiatan + '</td>' +
                            '<td>' + value.nama_subkegiatan + '</td>' +
                            '<td>' + currency(value.pagu_anggaran, {
                                symbol: 'Rp. ',
                                separator: '.',
                                precision: 0
                            }).format() + '</td>' +
                            '<td>' + currency(value.realisasi_keuangan, {
                                symbol: 'Rp. ',
                                separator: '.',
                                precision: 0
                            }).format() + '</td>' +
                            '<td>' + value.target_keuangan + '</td>' +
                            '<td>' + value.target_fisik + '</td>' +
                            '<td>' + value.realisasi_fisik + '</td>' +
                            '</tr>';
                    }
                })
                // })
                template +='</tbody>';
                template += '</table>';
                $("#contentData").html(template);

                var oTable = $('#tb-sakip').DataTable({
                    dom: 'Bfl<"header">rtip',
                    responsive: false,
                    pageLength: 50,
                    scrollX : true,
                    rowGroup:[ 0, 1,2,3],
                    columnDefs: [{
                        targets: [0],
                        visible: false
                    } ],
                    order: [[1, 'asc'], [2, 'asc']],
                    buttons: ['print', 'excelHtml5', 'pdfHtml5'],
                    "footerCallback": function (row, data, start, end, display) {
                    }
                });
            }

            if(kategori=='kas'){
                var template ='';
                var bulan = ['jan','feb','mar','apr','mei','jun','jul','agt','sep','okt','nop','des'];
                template += '<h4>Anggaran Kas</h4>';
                template += '<table class="table table-condensed table-responsive" id="tb-sakip" width="100%">';
                template += '<thead>';
                template += '<tr><th rowspan="2">OPD</th><th rowspan="2">Kegiatan</th>' +
                    '<th rowspan="2">Sub Kegiatan</th><th colspan="12">Anggaran Kas</th>' +
                    '<th rowspan="2">Total</th> </tr>';
                template += '<tr>';
                bulan.forEach(function (item) {
                    template += '<th>'+item+'</th>';
                })
                template += '</tr>';
                template += '</thead><tbody>'
                $.each(all.collection, function (key, value) {
                    template += '<tr>' +
                        '<td>' + value.nm_unit + '</td>' +
                        '<td>' + value.kegiatan + '</td>' +
                        '<td>' + value.sub_kegiatan + '</td>';
                    bulan.forEach(function (item) {
                        for (var keys in value) {
                            if(item==keys) {
                                template += '<td>' + currency(value[keys], {
                                    symbol: 'Rp. ',
                                    separator: '.',
                                    precision: 0
                                }).format() + '</td>';
                            }
                        }
                    })
                    template += '<td class="text-black text-bold">' + currency(value.total, {
                        symbol: 'Rp. ',
                        separator: '.',
                        precision: 0
                    }).format() + '</td>';
                    template +='</tr>';
                })
                template += '</tbody>';
                template += '</table>';
                $("#contentData").html(template);

                var oTable = $('#tb-sakip').DataTable({
                    dom: 'Bfl<"header">rtip',
                    responsive: false,
                    pageLength: 50,
                    scrollX : true,
                    rowGroup:[0],
                    columnDefs: [{
                        targets: [0],
                        visible: false
                    } ],
                    order: [[0, 'asc'], [1, 'asc']],
                    buttons: ['print', 'excelHtml5', 'pdfHtml5'],
                    "footerCallback": function (row, data, start, end, display) {
                    }
                });
            }

            if(kategori=='realkas'){
                var template ='';
                var bulan = ['jan','feb','mar','apr','mei','jun','jul','agt','sep','okt','nop','des'];
                template += '<h4>Realisasi Anggaran Kas</h4>';
                template += '<table class="table table-condensed table-responsive" id="tb-sakip" width="100%">';
                template += '<thead>';
                template += '<tr><th rowspan="2">OPD</th><th rowspan="2">Kegiatan</th>' +
                    '<th rowspan="2">Sub Kegiatan</th><th colspan="12">Anggaran Kas</th>' +
                    '<th rowspan="2">Total</th><th rowspan="2">Realisasi</th> </tr>';
                template += '<tr>';
                bulan.forEach(function (item) {
                    template += '<th>'+item+'</th>';
                })
                template += '</tr>';
                template += '</thead><tbody>'
                $.each(all.collection, function (key, value) {
                    template += '<tr>' +
                        '<td>' + value.nm_unit + '</td>' +
                        '<td>' + value.nm_kegiatan + '</td>' +
                        '<td>' + value.nm_sub_kegiatan + '</td>';
                    bulan.forEach(function (item) {
                        for (var keys in value) {
                            if(item==keys) {
                                template += '<td>' + currency(value[keys], {
                                    symbol: 'Rp. ',
                                    separator: '.',
                                    precision: 0
                                }).format() + '</td>';
                            }
                        }
                    })
                    template += '<td class="text-black text-bold">' + currency(value.total_angkas, {
                        symbol: 'Rp. ',
                        separator: '.',
                        precision: 0
                    }).format() + '</td>';
                    template += '<td class="text-black text-bold">' + currency(value.realisasi, {
                        symbol: 'Rp. ',
                        separator: '.',
                        precision: 0
                    }).format() + '</td>';
                    template +='</tr>';
                })
                template += '</tbody>';
                template += '</table>';
                $("#contentData").html(template);

                var oTable = $('#tb-sakip').DataTable({
                    dom: 'Bfl<"header">rtip',
                    responsive: false,
                    pageLength: 50,
                    scrollX : true,
                    rowGroup:[0],
                    columnDefs: [{
                        targets: [0],
                        visible: false
                    } ],
                    order: [[0, 'asc'], [1, 'asc']],
                    buttons: ['print', 'excelHtml5', 'pdfHtml5'],
                    "footerCallback": function (row, data, start, end, display) {
                    }
                });
            }

            if(kategori=='target'){
                var template ='';
                template += '<h4>Target Anggaran OPD</h4>';
                template += '<table class="table table-condensed table-responsive" id="tb-sakip" width="100%"><thead>' +
                    '<tr>' +
                    '<th>OPD</th>' +
                    '<th>Program</th>' +
                    '<th>Kegiatan</th>' +
                    '<th>Subkegiatan</th>' +
                    '<th>Target</th>' +
                    '<th>Anggaran</th> ' +
                    '</tr></thead><tbody>';
                var i=0;
                $.each(all.collection, function (key, value) {
                    i++;

                        template += '<tr>' +
                            '<td>' + value.nm_unit + '</td>' +
                            '<td>' + value.nm_program + '</td>' +
                            '<td>' + value.nm_kegiatan + '</td>' +
                            '<td>' + value.nm_sub_kegiatan + '</td>' +
                            '<td>' + currency(value.target, {
                                symbol: 'Rp. ',
                                separator: '.',
                                precision: 0
                            }).format() + '</td>' +
                            '<td>' + currency(value.anggaran, {
                                symbol: 'Rp. ',
                                separator: '.',
                                precision: 0
                            }).format() + '</td>' +
                            '</tr>';
                })
                // })
                template +='</tbody>';
                template += '</table>';
                $("#contentData").html(template);

                var oTable = $('#tb-sakip').DataTable({
                    dom: 'Bfl<"header">rtip',
                    responsive: false,
                    pageLength: 50,
                    scrollX : true,
                    rowGroup:[ 0, 1],
                    columnDefs: [{
                        targets: [0],
                        visible: false
                    } ],
                    order: [[0, 'asc']],
                    buttons: ['print', 'excelHtml5', 'pdfHtml5'],
                    "footerCallback": function (row, data, start, end, display) {
                    }
                });
            }
        }
    }

    generatechart = function(chart, judul,target, realisasi){
        $('#'+chart).highcharts({
            title: {
                text: judul
            },

            subtitle: {
                text: 'Tahun '+ $("#cmbtahun").val()
            },

            yAxis: {
                title: {
                    text: '%'
                }
            },
            xAxis: {
                categories: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec']
            },

            plotOptions: {
                line: {
                    dataLabels: {
                        enabled: true
                    },
                    enableMouseTracking: false
                },
                series: {
                    label: {
                        connectorAllowed: false
                    }
                }
            },

            series: [{
                name: 'Target',
                data: target

            },{
                name: 'Realisasi',
                data: realisasi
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