$(document).ready(function () {
    $('.select2').select2();
    // initSelect2Unit($("#id_unit"),'','');

    var periodeMulai = $("#periode_mulai").val();
    var periodeSelesai = $("#periode_selesai").val();
    var tahun = $("#tahun").val();
    var pp = {
        tahun: $('#tahun').val(),
        id_unit: $('#id_unit').val(),
        id_daerah:$('#id_daerah').val(),
        id_renstra:$('#id_renstra').val(),
        kategori:'TJ',
        with_parent: 1
    };
    initSelect2Renstra($("#id_ik"),pp)

    var semester = JSON.parse($("#semester").text());
    $("#semester").remove();


    $("#formFilter [name='id_unit']").change(function (){
        /* $("#formFilter [name='id_daerah']").val(null).trigger("change.select2");
         if($(this).find("option[value='"+$(this).val()+"']").text().trim().toLowerCase() == "kecamatan"){
             $("#formFilter [name='id_daerah']").parents(".form-group").slideDown('fast');
         }else{
             $("#formFilter [name='id_daerah']").parents(".form-group").hide();
             fetchLaporan();
         }*/

        location.replace(base_url + "/sakip/progress/capaian/" + $(this).val()+"/"+$("#id_daerah").val() +"/"+$("#tahun").val());
    });

    $("#formFilter [name='id_ik']").change(function () {
        location.replace(base_url + "/sakip/progress/rekap/" + $(this).val()+"/"+$("#id_unit").val()+"/"+$("#id_daerah").val()+"/"+$("#tahun").val());
    });

    $("#formFilter [name='id_renstra']").change(function (){
        location.replace(base_url + "/sakip/progress/capaian/" + $("#id_unit").val()+"/"+$("#id_daerah").val()+"/"+$(this).val());
    });

    $("#formFilter [name='tahun']").change(function (){
        location.replace(base_url + "/sakip/progress/capaian/" + $("#id_unit").val()+"/"+$("#id_daerah").val()+"/"+$(this).val());
    });
    $("#formFilter [name='id_daerah']").change(function (){
        location.replace(base_url + "/sakip/progress/capaian/" + $("#id_unit").val()+"/"+$(this).val()+"/"+$("#tahun").val());
    });
    fetchLaporan();
    function fetchLaporan (){
        $("body").loading('start');
        var formData = new FormData($('#formFilter')[0]);
        // console.log($('#formFilter')[0];
        $.ajax({
            url : base_url + "/sakip/progress/gridrekap",
            type: 'post',
            processData: false,
            contentType: false,
            data: formData,
            success: function (data) {
                $("body").loading('stop');
                var template = "", templaterenstra="", chartkinerja="", chartanggaran="";
                $("#id_renstra").val(data.renstra.id_renstra);
                if(data.kategori=='TJ') {
                    $(".sasaran").hide();
                    $(".tujuan").show();
                    templaterenstra += templateRenstraRow(data.renstra, data.label_renstra, data.label_kinerja);
                    $("#reportHeaderContainer").html(templaterenstra);
                    generateprogresschart('chartTujuan', 'Indikator Tujuan', data.indikator_tujuan);
                    generateprogresschart('chartSasaran', 'Indikator Sasaran', data.indikator_sasaran);
                }else if(data.kategori=='IT'){
                    $(".sasaran").hide();
                    $(".tujuan").show();
                    templaterenstra += templateRenstraRow(data.renstra, data.label_renstra, data.label_kinerja);
                    $("#reportHeaderContainer").html(templaterenstra);
                    // generateprogresschart('chartTujuan', 'Indikator Tujuan',data.indikator_tujuan);
                    generateprogresschart('chartSasaran', 'Indikator Sasaran',data.indikator_sasaran);
                }else {
                    $(".tujuan").hide();
                    $(".sasaran").show();
                    templaterenstra += templateRenstra(data.renstra, data.label_renstra,data.label_indikator);
                    /*if(data.kategori=='SS' || data.kategori=='IK' || data.kategori=='IT') template += templateIk(data.indikator_kinerja, data.label_kinerja);
                    else template += templateProgram(data.indikator_kinerja, data.label_kinerja);*/
                    template += templateIk(data.indikator_kinerja, data.label_kinerja,data.indikator_tujuan, data.renstra);
                    $("#reportHeaderContainer").html(templaterenstra);
                    $("#reportContainer").html(template);
                    // generateprogresschart('chartTujuan', 'Indikator Tujuan', data.indikator_tujuan);
                    chartMonitoring(data.indikator_tujuan,data.kategori_unit,$('#tahun').val());
                }
            }
        })
    }

    chartTujuan = function(element,judul,data){
        var a=[], b=[], target=[], realisasi=[],kategori=[];
        var flag=[],series=[],jml=[];

        for(var i = 0; i < data.length; i++){
            if( flag[data[i].uraian]) continue;
            flag[data[i].uraian] = true;
            kategori.push(data[i]['uraian']);
        }

        for(var i = 0; i < kategori.length; i++) {
            a[i] = 0, b[i] = 0;
            if (data) {
                $.each(data, function (key, value) {
                    if(value['id_unit']==null || value['id_unit']=='') value['id_unit']=$('#id_unit').val();
                    var link = '<a href="'+base_url+'/sakip/progress/rekap/'+value['id_detail_renstra']+'/'+value['id_unit']+'/'+value['id_daerah']+'/'+value['tahun']+'">'+value['uraian']+'</a>';
                    if (kategori[i] == value['uraian']) {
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
        generatebarchart(element,judul, series, target, realisasi);
    }

    generateprogresschart = function (element,judul,data){
        var flag={}, pengampu={};
        var t='<h4>'+judul+'</h4>';

        var i=0;
        $.each(data, function (key, value) {
            i++;
            if(value.is_min==1){
                var color = "danger";
            }else {
                if (i % 2) var color = "primary";
                else var color = "purple";
            }

            if(value.realisasi_renstra) value.realisasi_renstra= parseFloat(value.realisasi_renstra).toFixed(2);
            if(value['id_unit']==null || value['id_unit']=='') value['id_unit']=$('#id_unit').val();

            if(value.rpjmd && value.rpjmd.length > 0) {
                var link =value.kode_urut +'.'+ value.urut +'. '+ value.uraian;
            }else{
                var link = '<a href="'+base_url+'/sakip/progress/rekap/'+value['id_detail_renstra']+'/'+value['id_unit']+'/'+value['id_daerah']+'/'+value['tahun']+'">'+value.kode_urut +'.'+ value.urut +'. '+ value.uraian+'</a>';
            }
            if(value.is_min==1) var capaian = parseFloat(parseFloat(value.target_renstra/value.realisasi_renstra) * 100).toFixed(2);
            else  var capaian = parseFloat(parseFloat(value.realisasi_renstra/value.target_renstra) * 100).toFixed(2);
            t += '<div class="panel"><div class="panel-body" style="background-color: #e9eeef">\n' +
                '                                    <div class="pull-right"> <ul class="list-unstyled text-center">\n' +
                '                                    <li class="col-xs-4">\n' +
                '                                        <span class="text-normal text-main text-bold">'+parseFloat(value.target_renstra).toFixed(2)+'</span>\n' +
                '                                        <p class="text-muted mar-no text-sm">target</p>\n' +
                '                                    </li>\n' +
                '                                    <li class="col-xs-8">\n' +
                '                                        <span class="text-normal text-main text-bold">'+(capaian < 100?'<span class="text-danger"><i class="fa fa-arrow-down"></i> </span>':(capaian > 100?'<span class="text-success"><i class="fa fa-arrow-up"></i> </span>':'')) + ' ' +(value.realisasi_renstra?parseFloat(value.realisasi_renstra).toFixed(2):'-')+'</span>\n' +
                '                                        <p class="text-muted mar-no text-sm">realisasi</p>\n' +
                '                                    </li></ul></div>' +
                '                                    <p class="text-black text-bold">'+link+' '+(value.is_min==1?' <small><i><span class="text-xs text-danger">*) minimum</span></i></small>':'')+'</p>\n' +
                '                                    <div class="progress progress-lg">\n' +
                '                                        <div class="progress-bar progress-bar-striped progress-bar-'+color+'" style="width: '+(capaian>100?100:capaian)+'%;">\n' +
                '                                            <span class="sr-only">'+capaian+'%</span><div class="progress-value">'+capaian+'%</div>\n' +
                '                                        </div>\n' +
                '                                    </div>';
            if(value.rpjmd && value.rpjmd.length > 0){
                var pengampu =[], flag=[];

                t += '<div class="col-lg-12">\n' +
                    '                            <p class="text-uppercase text-semibold text-main">PD Pengampu</p>\n' +
                    '                            <ul class="list-unstyled">';

                for(var n = 0; n < value.rpjmd.length; n++) {
                    if (flag[value.rpjmd[n].id_unit]) continue;
                    flag[value.rpjmd[n].id_unit] = true;
                    pengampu.push({'id_detail_renstra': value.rpjmd[n].id_detail_renstra, 'unit':value.rpjmd[n].unit,'id_unit':value.rpjmd[n].id_unit,
                        'id_daerah':value.rpjmd[n].id_daerah, 'tahun':value.rpjmd[n].tahun,
                        'is_min':value.rpjmd[n].is_min, 'uraian':value.rpjmd[n].uraian,
                        'uraian_parent':value.rpjmd[n].uraian_parent,
                        'target_renstra':value.rpjmd[n].target_renstra, 'realisasi_renstra':value.rpjmd[n].realisasi_renstra,
                        'kode_urut':value.rpjmd[n].kode_urut, 'urut':value.rpjmd[n].urut,
                        'kode_urut_parent':value.rpjmd[n].kodeurut_parent, 'urut_parent':value.rpjmd[n].urut_parent
                    });
                }
                var x=0;
                pengampu.forEach(function (item) {
                    x++;
                    if(item.is_min==1){
                        var color = "danger";
                    }else {
                        if (x % 2) var color = "info";
                        else var color = "primary";
                    }
                    if(item.realisasi_renstra==null) item.realisasi_renstra=0;
                    var linkr = '<a href="'+base_url+'/sakip/progress/rekap/'+item.id_detail_renstra+'/'+item.id_unit+'/'+item.id_daerah+'/'+item.tahun+'" class="text-bold">'+item.kode_urut_parent +'.'+ item.urut_parent +'. '+ item.uraian_parent+'</a>';
                    if(item.is_min==1) var capaian = parseFloat(parseFloat(item.target_renstra/item.realisasi_renstra) * 100).toFixed(2);
                    else  var capaian = parseFloat(parseFloat(item.realisasi_renstra/item.target_renstra) * 100).toFixed(2);
                    if(item.realisasi_renstra) item.realisasi_renstra= parseFloat(item.realisasi_renstra).toFixed(2);
                    t +='                                    <div class="pull-right"> <ul class="list-unstyled text-center">\n' +
                        '                                    <li class="col-xs-4">\n' +
                        '                                        <span class="text-normal text-main text-bold">'+parseFloat(item.target_renstra).toFixed(2)+'</span>\n' +
                        '                                        <p class="text-muted mar-no text-sm">target</p>\n' +
                        '                                    </li>\n' +
                        '                                    <li class="col-xs-8">\n' +
                        '                                        <span class="text-normal text-main text-bold">'+(capaian < 100?'<span class="text-danger"><i class="fa fa-arrow-down"></i> </span>':(capaian > 100?'<span class="text-success"><i class="fa fa-arrow-up"></i> </span>':'')) + ' ' +(item.realisasi_renstra?parseFloat(item.realisasi_renstra).toFixed(2):'-')+'</span>\n' +
                        '                                        <p class="text-muted mar-no text-sm">realisasi</p>\n' +
                        '                                    </li></ul></div>' +
                        '                                    <p class="text-black text-bold">'+item.unit +' - '+ linkr+' '+(item.is_min==1?' <small><i><span class="text-xs text-danger">*) minimum</span></i></small>':'')+'</p>\n' +
                        '                                    <div class="progress">\n' +
                        '                                        <div class="progress-bar progress-bar-'+color+'" style="width: '+(capaian>100?100:capaian)+'%;">\n' +
                        '                                            <span class="sr-only">'+capaian+'%</span><div class="progress-value">'+capaian+'%</div>\n' +
                        '                                        </div>\n' +
                        '                                    </div>';
                });

                t +='</ul></div>';

            }
            t +='</div></div>';
        });


        $("#"+element).html(t);
    }

    generatebarchart = function(chart, judul, kategori, target, realisasi){
        $('#'+chart).highcharts({
            chart: {
                type: 'bar'
            },
            title: {
                text: judul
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
                bar: {
                    dataLabels: {
                        enabled: true
                    }
                }
            },

            credits: {
                enabled: false
            },
            series: [{
                name: 'Target',
                data: target,
                pointWidth: 28,
                color: '#25476a'

            },{
                name: 'Realisasi',
                data: realisasi,
                pointWidth: 28,
                /*dataLabels: {
                    enabled: true,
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
                        [0, '#25476a'],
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

    var bg_semester = ['bg-amber-100', 'bg-teal-100', 'bg-light-blue-100', 'bg-green-100'];
    var bg_semester_group = ['bg-amber-200', 'bg-teal-200', 'bg-light-blue-200', 'bg-green-200'];

    function chartMonitoring(indikator_kinerja,kategori_unit,tahun) {
        var nilai=[],kategori =[],diffKinerja=[],diffAnggaran=[], kinerja=[], anggaran=[], targetkinerja=[], targetanggaran=[],persenkinerja=[], persenanggaran=[];

        // if(($("#kategori").val()!='IS' && $("#kategori").val()!='IG')) {
        var semesterPeriode = [];
        for (var tahun = $("#periode_mulai").val(); tahun <= $("#periode_selesai").val(); tahun++) {
            if(tahun==$("#tahun").val()){
                kategori.push(tahun);
                semesterPeriode.push({'semester':tahun, 'id_semester':tahun});
            }
        }
        semester =semesterPeriode;
        /* }else{
             semester.forEach(function (item, indexSemester) {
                 kategori.push(item.semester);
             });
         }*/
        //console.log(semester);
        var jmlCapaian = {}, realisasi=[];
        var jmlCapaianAnggaran = {};
        var jmlTarget = {}, targetSemester={}, realisasiSemester={};
        var jmlTargetAnggaran={},targetAnggaranSemester={}, realisasiAnggaranSemester={};
        if(indikator_kinerja) {
            var i=0;
            indikator_kinerja.forEach(function (item) {
                if(item.uraian_parent!=null || item.uraian_parent!='null') {
                    i++;
                    semester.forEach(function (itemSemester, indexSemester) {
                        if (!jmlCapaian[itemSemester.id_semester])
                            jmlCapaian[itemSemester.id_semester] = 0
                        if (!jmlCapaianAnggaran[itemSemester.id_semester])
                            jmlCapaianAnggaran[itemSemester.id_semester] = 0;
                        if (!jmlTarget[itemSemester.id_semester])
                            jmlTarget[itemSemester.id_semester] = 0;
                        if (!targetSemester[itemSemester.id_semester])
                            targetSemester[itemSemester.id_semester] = 0;
                        if (!realisasiSemester[itemSemester.id_semester])
                            realisasiSemester[itemSemester.id_semester] = 0;
                        if (!targetAnggaranSemester[itemSemester.id_semester])
                            targetAnggaranSemester[itemSemester.id_semester] = 0;
                        if (!realisasiAnggaranSemester[itemSemester.id_semester])
                            realisasiAnggaranSemester[itemSemester.id_semester] = 0;
                        if (!jmlTargetAnggaran[itemSemester.id_semester])
                            jmlTargetAnggaran[itemSemester.id_semester] = 0;
                        var target = 0;
                        var realisasi = 0;
                        var capaian = 0;
                        var anggaranCapaian = 0;
                        var anggaranTarget = 0;
                        var periode = '', periodeAnggaran = '';
                        if (item.semester.length > 0) {
                            item.semester.forEach(function (itemKinerja) {
                                /* if (($("#kategori").val() != 'IS' && $("#kategori").val() != 'IG')) periode = itemKinerja.tahun;
                                 else periode = itemKinerja.id_semester;*/
                                periode = itemKinerja.tahun;
                                idkinerja = periode+itemKinerja.id_detail_renstra;
                                if (periode == itemSemester.id_semester && itemKinerja.id_semester==null) {
                                    if (itemKinerja.target_renstra == null) itemKinerja.target_renstra = 0;
                                    if (itemKinerja.realisasi_renstra == null) itemKinerja.realisasi_renstra = 0;

                                    if (item.is_min == 1) capaian = ((itemKinerja.target_renstra / itemKinerja.realisasi_renstra) * 100).toFixed(2);
                                    else capaian = ((itemKinerja.realisasi_renstra / itemKinerja.target_renstra) * 100).toFixed(2);
                                    target = itemKinerja.target_renstra;
                                    realisasi = itemKinerja.realisasi_renstra;
                                    if (!isNaN(capaian)) jmlCapaian[itemSemester.id_semester] += parseFloat(parseFloat(capaian).toFixed(2));
                                    jmlTarget[itemSemester.id_semester] += parseFloat(1);
                                    targetSemester[itemSemester.id_semester] += parseFloat(itemKinerja.target_renstra);
                                    realisasiSemester[itemSemester.id_semester] += parseFloat(itemKinerja.realisasi_renstra);
                                }
                            });
                        }

                        var isExist = false;

                        item.anggaran.forEach(function (itemAnggaran) {
                            /*if (($("#kategori").val() != 'IS' && $("#kategori").val() != 'IG')) periodeAnggaran = itemAnggaran.tahun;
                            else periodeAnggaran = itemAnggaran.id_semester;*/
                            periodeAnggaran = itemAnggaran.tahun;

                            if (periodeAnggaran == itemSemester.id_semester  && itemAnggaran.id_semester==null) {
                                isExist = true;
                                if (itemAnggaran.target_renstra == null) itemAnggaran.target_renstra = 0;
                                if (itemAnggaran.realisasi_renstra == null) itemAnggaran.realisasi_renstra = 0;
                                if (itemAnggaran.realisasi_renstra) anggaranCapaian = ((itemAnggaran.realisasi_renstra / itemAnggaran.target_renstra) * 100).toFixed(2);
                                if (itemAnggaran.target_renstra) anggaranTarget = itemAnggaran.target_renstra;
                                jmlCapaianAnggaran[itemSemester.id_semester] += parseFloat(anggaranCapaian);
                                jmlTargetAnggaran[itemSemester.id_semester] += parseFloat(1);
                                targetAnggaranSemester[itemSemester.id_semester] += parseFloat(itemAnggaran.target_renstra);
                                realisasiAnggaranSemester[itemSemester.id_semester] += parseFloat(itemAnggaran.realisasi_renstra);
                            }
                        });

                    });
                }
            });
            // if(kategori_unit!='pemda') {
            semester.forEach(function (itemSemester, indexSemester) {
                /*targetkinerja.push((jmlTarget[itemSemester.id_semester]/indikator_kinerja.length)*100);
                kinerja.push((jmlCapaian[itemSemester.id_semester] / indikator_kinerja.length));
                targetanggaran.push((jmlTargetAnggaran[itemSemester.id_semester]/indikator_kinerja.length)*100);
                anggaran.push((jmlCapaianAnggaran[itemSemester.id_semester] / indikator_kinerja.length));*/

                //console.log(jmlCapaian[itemSemester.id_semester]);
                targetkinerja.push(parseFloat(targetSemester[itemSemester.id_semester]).toFixed(2));
                kinerja.push(parseFloat(realisasiSemester[itemSemester.id_semester]).toFixed(2));
                targetanggaran.push(targetAnggaranSemester[itemSemester.id_semester]);
                diffKinerja.push(parseFloat(realisasiSemester[itemSemester.id_semester]-targetSemester[itemSemester.id_semester]));
                diffAnggaran.push(parseFloat(realisasiAnggaranSemester[itemSemester.id_semester]-targetAnggaranSemester[itemSemester.id_semester]));
                anggaran.push(realisasiAnggaranSemester[itemSemester.id_semester]);
                persenkinerja.push((jmlCapaian[itemSemester.id_semester] / indikator_kinerja.length));
                persenanggaran.push((jmlCapaianAnggaran[itemSemester.id_semester] / indikator_kinerja.length));
                console.log((realisasiSemester[itemSemester.id_semester]/targetSemester[itemSemester.id_semester]) * 100);
            });


            progresschart('chartKinerja','Target & Realisasi Kinerja', kategori, targetkinerja, parseFloat(kinerja).toFixed(2), parseFloat(persenkinerja).toFixed(2),parseFloat(diffKinerja).toFixed(2));
            progresschart('chartAnggaran','Target & Realisasi Anggaran', kategori,  formatCurrency(targetanggaran,",","."),  formatCurrency(anggaran,",","."),parseFloat(persenanggaran).toFixed(2),formatCurrency(diffAnggaran,",","."));
        }
    }

    progresschart = function(chart, judul, kategori, target, realisasi,capaian,diff){
        var t='';

        var i=0,flag=[], tujuan=[];
        if (capaian < 70) {
            var color = "danger";
        } else {
            if (i % 2) var color = "success";
            else var color = "success";
        }
        /*diff = parseFloat(diff);
        realisasi = parseFloat(realisasi);
        capaian = parseFloat(capaian);*/
        t +='<div class="col-md-12">\n' +
            '\t\t\t\t\t                            <p class="text-uppercase text-semibold text-main">'+judul+'</p><p>\n' +
            '\t\t\t\t\t                                        <span>Target</span>\n' +
            '\t\t\t\t\t                                        <span class="pad-lft text-semibold">\n' +
            '\t\t\t\t\t                                        <span class="text-lg">'+target+'</span></span>\n' +
            '\t\t\t\t\t                                        <span class="pull-md-left text-black">&nbsp; &nbsp;Realisasi</span>\n' +
            '\t\t\t\t\t                                        <span class="pad-lft text-semibold">\n' +
            '\t\t\t\t\t                                        <span class="text-lg text-black">'+realisasi+'</span>\n' +
            '\t\t\t\t\t                                        </span>\n' +
            '\t\t\t\t\t                                    </p>\n' +

            '\t\t\t\t\t                            <ul class="list-unstyled">\n' +
            '\t\t\t\t\t                                <li>\n' +
            '\t\t\t\t\t                                    <div class="media pad-btm">\n' +
            '\t\t\t\t\t                                        <div class="media-left">\n' +
            '\t\t\t\t\t                                        </div>\n' +
            '\t\t\t\t\t                                        <div class="media-body">\n' +
            '\t\t\t\t\t                                            <span class="text-2x text-thin text-main" style="font-size:1.6em!important;"> <i class="pci-caret-'+(capaian < 100?'down':'up') +' text-'+color+'"></i> '+(capaian < 100?diff:(diff> 0? '+'+ diff:realisasi)) +'</span>\n' +
            '\t\t\t\t\t                                        </div>\n' +
            '\t\t\t\t\t                                    </div>\n' +
            '\t\t\t\t\t                                </li>\n' +
            '\t\t\t\t\t                                <li class="pad-btm">\n' +
            '\t\t\t\t\t                                    <div class="clearfix">\n' +
            '\t\t\t\t\t                                        <p class="pull-left mar-no">Capaian</p>\n' +
            '\t\t\t\t\t                                        <p class="pull-right mar-no label label-'+color+'">'+capaian+'%</p>\n' +
            '\t\t\t\t\t                                    </div>\n' +
            '\t\t\t\t\t                                    <div class="progress progress-sm">\n' +
            '\t\t\t\t\t                                        <div class="progress-bar  progress-bar-' + color + '" style="width: '+(capaian>100?'100':capaian)+'%;">\n' +
            '\t\t\t\t\t                                            <span class="sr-only">'+capaian+'% Complete</span>\n' +
            '\t\t\t\t\t                                        </div>\n' +
            '\t\t\t\t\t                                    </div>\n' +
            '\t\t\t\t\t                                </li>\n' +

            '\t\t\t\t\t                            </ul>\n' +
            '\t\t\t\t\t                        </div>';



        $("#"+chart).html(t);
    }

    generatechart = function(chart, judul, kategori, target, realisasi,persen){
        // console.log(persen);
        $('#'+chart).highcharts({
            chart: {
                zoomType: 'xy'
            },
            title: {
                text: judul
            },

            xAxis: {
                categories: kategori,
                crosshair: true,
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
            yAxis: [{ // Primary yAxis
                labels: {
                    format: '{value} %',
                    style: {
                        color: Highcharts.getOptions().colors[1]
                    }
                },
                title: {
                    text: '% Capaian',
                    style: {
                        color: Highcharts.getOptions().colors[1]
                    }
                }
            }, { // Secondary yAxis
                title: {
                    text: 'Target & Realisasi',
                    style: {
                        color: Highcharts.getOptions().colors[0]
                    }
                },
                labels: {
                    format: '{value}',
                    style: {
                        color: Highcharts.getOptions().colors[0]
                    }
                },
                opposite: true
            }],
            tooltip: {
                shared: true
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
                type: 'column',
                yAxis: 1,
                name: 'Target',
                data: target,
                pointWidth: 28,
                color:'#25476a'
            },{
                type: 'column',
                yAxis: 1,
                name: 'Realisasi',
                data: realisasi,
                pointWidth: 28,
                color: {
                    linearGradient: {
                        x1: 0,
                        x2: 0,
                        y1: 0,
                        y2: 1
                    },
                    stops: [
                        [0, '#25476a'],
                        [1, '#ff66AA']
                    ]
                }
            },{
                name: '% Capaian',
                type: 'spline',
                data: persen,
                tooltip: {
                    valueSuffix: '%'
                }
            }]
        });
    }

    function templateRenstraRow(item,label=null, label_tujuan=null) {
        var template ="";
        //console.log(item.unit);
        if(item) {
            //renstra.forEach(function (item) {
            template += "<h4>Indikator Tujuan dan Indikator Sasaran "+item.unit+"</h4>";
            //})
        }
        template += "<table class='table'>";
        if(item) {
            // renstra.forEach(function (item) {
            var link = item.uraian;
            template += "<tr>" +
                "<td width='20%'><b>"+label+"</b></td>";
            template += "<td width='1%'>:</td>";
            template += "<td>"+item.uraian_parent+"</td>";
            template += "</tr>";
            template += "<tr>" +
                "<td><b>"+label_tujuan+"</b></td>";
            template += "<td>:</td>";
            template += "<td class='text-bold text-black'>"+link+"</td>";
            template += "</tr>";
            // })
        }
        template += "</table>";
        return template;
    }

    function templateRenstra(renstra,label=null, label_indikator=null) {
        var template ="";
        var  item = renstra;
        if(renstra) {
            template += "<h4>Monitoring "+label+" dan "+label_indikator +" "+item.unit+"</h4>";
        }
        template += "<table class='table'>";
        if(renstra) {
            // renstra.forEach(function (item) {
            if(item.id_gp) var link = '<a href="'+base_url+'/sakip/progress/rekap/'+item.id_gp+'/'+item.id_unit+'/'+item.id_daerah+'/'+$("#tahun").val()+'">'+item.uraian+'</a>';
            else var link = item.uraian;
            template += "<tr>" +
                "<td width='20%'><b>"+label+"</b></td>";
            template += "<td width='1%'>:</td>";
            template += "<td>"+item.uraian_parent+"</td>";
            template += "</tr>";
            template += "<tr>" +
                "<td><b>"+label_indikator+"</b></td>";
            template += "<td>:</td>";
            template += "<td class='text-bold text-black'>"+link+"</td>";
            template += "</tr>";
            //})
        }
        template += "</table>";
        return template;
    }

    function templateIk(indikator_kinerja,label=null, indikator_tujuan=null, renstra=null){
        var nilai=[],kategori =[], kinerja=[], anggaran=[], targetkinerja=[], targetanggaran=[],persenkinerja=[], persenanggaran=[];
        var  months = ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];
        //if(($("#kategori").val()!='IS' && $("#kategori").val()!='IG')) {
        var semesterPeriode = [];
        for (var tahun = $("#periode_mulai").val(); tahun <= $("#periode_selesai").val(); tahun++) {
            if(tahun==$("#tahun").val()) {
                kategori.push(tahun);
                semesterPeriode.push({'semester': tahun, 'id_semester': tahun});
            }
        }
        semester =semesterPeriode;
        /* }else{
             semester.forEach(function (item, indexSemester) {
                 kategori.push(item.semester);
             });
         }*/
        var template = "<div>" +
            "<div class='panel bg-gray'> <table class='table'>" +
            "<tr><th>Bulan</th><th>Faktor Penghambat</th><th>Faktor Pendorong</th></tr>" ;
        //console.log(indikator_tujuan);
            if(indikator_tujuan) {
                indikator_tujuan.forEach(function (item) {
                    item.semester.forEach(function (itemTujuan) {
                        if ((itemTujuan.id_semester == null || itemTujuan.id_semester == '') && itemTujuan.tahun == $("#tahun").val()) {
                            //console.log(itemTujuan.kinerja_bulan);
                            if (itemTujuan.kinerja_bulan) {
                                var kinerjabulan = itemTujuan.kinerja_bulan.split("----");
                                var pendorong='', penghambat='', catatan='';
                                kinerjabulan.forEach(function (itembulan) {
                                    var k = itembulan.split("|");
                                    catatan = (k[2] != null ? k[2] : '-');
                                    pendorong = (k[4] != null ? k[4] : '-');
                                    penghambat = (k[5] != null ? k[5] : '-');
                                    if(pendorong || penghambat) template += "<tr><td>" + months[k[0]-1] + "</td><td>" + (penghambat != null ? penghambat : '-') + "</td><td>" + (pendorong != null ? pendorong : '-') + "</td></tr>";
                                });
                            }
                        }
                    });
                });
            }

            template +="</table> </div>" +
            "<div class='panel'><table class='table table-striped'><tr><th>**Catatan Kepala Daerah &nbsp;<button class='btn btn-catatan-walikota btn-icon btn-dark pull-right' onclick='catatanwalikota()' data-toggle='tooltip' title='Tambah Catatan Kepala Daerah'>Tambah Catatan <i class='fa fa-plus'></i></button></th></tr>" ;
        if(indikator_tujuan) {
            indikator_tujuan.forEach(function (item) {
                item.semester.forEach(function (itemTujuan) {
                    if ((itemTujuan.id_semester == null || itemTujuan.id_semester == '') && itemTujuan.tahun == $("#tahun").val()) {
                        //console.log(itemTujuan.kinerja_bulan);
                        $("#modalFormRenstra [name='is_baru']").val(0);
                        $("#modalFormRenstra [name='id_kinerja_renstra']").val(itemTujuan.id_kinerja_renstra);
                        if (itemTujuan.kinerja_bulan) {
                            var kinerjabulan = itemTujuan.kinerja_bulan.split("----");
                            var pendorong='', penghambat='', catatan='';
                            kinerjabulan.forEach(function (itembulan) {
                                var k = itembulan.split("|");
                                catatan = (k[2] != null ? k[2] : '-');
                                if(catatan) template += "<tr><td>" + months[k[0]-1] + ": &nbsp;" + (catatan != null ? catatan : '-') + "</td></tr>";
                            });
                        }else  $("#modalFormRenstra [name='is_baru']").val(1);
                    }
                });
            });
        }else{
            $("#modalFormRenstra [name='id_kinerja_renstra']").val('');
            $("#modalFormRenstra [name='is_baru']").val(1);
        }

            template += " </table> </div> " +
            "<div class='table-responsive'><table class='table table-bordered table-striped'>";
        template += "<thead>" +
            "<tr>" +
            "<th rowspan='3' class='text-center' style='vertical-align: middle'>No</th>" +
            "<th rowspan='3' class='text-center' style='vertical-align: middle'>"+label+"</th>" +
            "<th rowspan='3' class='text-center' style='vertical-align: middle'>Indikator "+label+"</th>";
        semester.forEach(function (item, indexSemester){
            template += "<th colspan='4' class='text-center "+bg_semester[indexSemester]+"'>"+item.semester+"</th>";
        });
        template += "</tr>"+"<tr>";
        semester.forEach(function (item, indexSemester){
            template += "<th colspan='2' class='text-center "+bg_semester[indexSemester]+"'>Kinerja</th>";
            template += "<th colspan='2' class='text-center "+bg_semester[indexSemester]+"'>Anggaran</th>";
        });
        template += "</tr>"+"<tr>";

        semester.forEach(function (item, indexSemester){
            template += "<th class='text-center "+bg_semester[indexSemester]+"'>Target</th>";
            template += "<th class='text-center "+bg_semester[indexSemester]+"'>Realisasi</th>";
            template += "<th class='text-center "+bg_semester[indexSemester]+"'>Pagu</th>";
            template += "<th class='text-center "+bg_semester[indexSemester]+"'>Realisasi</th>";
        });
        template += "</tr>" +
            "</thead><tbody>";

        var jmlCapaian = {}, realisasi=[];
        var jmlCapaianAnggaran = {};
        var jmlTarget = {}, targetSemester={}, realisasiSemester={};
        var jmlTargetAnggaran={},targetAnggaranSemester={}, realisasiAnggaranSemester={};
        var pembagi = 0;

        if(indikator_kinerja) {
            indikator_kinerja.forEach(function (item) {
                if(item.uraian_parent!=null ) {
                    var subCapaianAnggaran=0;
                    if(item.id_gp==renstra.id_parent) {
                        var link = '<a href="' + base_url + '/sakip/progress/rekap/' + item.id_detail_renstra + '/' + item.id_unit + '/' + item.id_daerah + '/' + $("#tahun").val() + '">' + item.uraian + '</a>';
                        /*template += "<tr>" +
                            "<td class='text-center'>" + item.kode_urut + '.' + item.urut + "</td>" +
                            "<td>" + item.uraian_parent + "</td>" +
                            "<td class='text-black text-bold'>" + link + "</td>";*/
                        semester.forEach(function (itemSemester, indexSemester) {
                            if (!jmlCapaian[itemSemester.id_semester])
                                jmlCapaian[itemSemester.id_semester] = 0
                            if (!jmlCapaianAnggaran[itemSemester.id_semester])
                                jmlCapaianAnggaran[itemSemester.id_semester] = 0;
                            if (!jmlTarget[itemSemester.id_semester])
                                jmlTarget[itemSemester.id_semester] = 0;
                            if (!targetSemester[itemSemester.id_semester])
                                targetSemester[itemSemester.id_semester] = 0;
                            if (!realisasiSemester[itemSemester.id_semester])
                                realisasiSemester[itemSemester.id_semester] = 0;
                            if (!targetAnggaranSemester[itemSemester.id_semester])
                                targetAnggaranSemester[itemSemester.id_semester] = 0;
                            if (!realisasiAnggaranSemester[itemSemester.id_semester])
                                realisasiAnggaranSemester[itemSemester.id_semester] = 0;
                            if (!jmlTargetAnggaran[itemSemester.id_semester])
                                jmlTargetAnggaran[itemSemester.id_semester] = 0;
                            var target = 0;
                            var realisasi = 0;
                            var capaian = 0;
                            var anggaranCapaian = 0;
                            var anggaranTarget = 0;
                            var anggaranRealisasi = 0;
                            var periode = '', periodeAnggaran = '';
                            var isExistCapaian = false;
                            if (item.semester.length > 0) {
                                item.semester.forEach(function (itemKinerja) {
                                    /*if (($("#kategori").val() != 'IS' && $("#kategori").val() != 'IG')) periode = itemKinerja.tahun;
                                    else periode = itemKinerja.id_semester;*/

                                    periode = itemKinerja.tahun;
                                    if (periode < 5) var idkinerja = $("#tahun").val() + itemSemester.id_semester + itemKinerja.id_detail_renstra;
                                    else var idkinerja = $("#tahun").val() + itemKinerja.id_detail_renstra;

                                    // console.log(idkinerja + '' + itemSemester.id_semester);
                                    if (periode == itemSemester.id_semester && itemKinerja.id_unit == item.id_unit && itemKinerja.id_kinerja_renstra == idkinerja) {
                                        isExistCapaian = true;
                                        if (itemKinerja.target_renstra == null) itemKinerja.target_renstra = 0;
                                        if (itemKinerja.realisasi_renstra == null) itemKinerja.realisasi_renstra = 0;

                                        if (item.is_min == 1) capaian = parseFloat(((itemKinerja.target_renstra / itemKinerja.realisasi_renstra) * 100)).toFixed(2);
                                        else capaian = parseFloat(((itemKinerja.realisasi_renstra / itemKinerja.target_renstra) * 100)).toFixed(2);
                                        target = parseFloat(itemKinerja.target_renstra).toFixed(2);
                                        realisasi = parseFloat(itemKinerja.realisasi_renstra).toFixed(2);
                                        if (!isNaN(capaian)) jmlCapaian[itemSemester.id_semester] += parseFloat(parseFloat(capaian).toFixed(2));
                                        //console.log(jmlCapaian[itemSemester.id_semester] + ' '+ itemSemester.id_semester);
                                        jmlTarget[itemSemester.id_semester] += parseFloat(1);
                                        targetSemester[itemSemester.id_semester] += parseFloat(itemKinerja.target_renstra);
                                        realisasiSemester[itemSemester.id_semester] += parseFloat(itemKinerja.realisasi_renstra);
                                    }
                                });
                            }
                            var bg_colors = bg_semester[indexSemester];
                            var bg_color = bg_semester[indexSemester];
                            var persen = parseFloat(parseFloat(realisasi / target) * 100).toFixed(2);

                            if (realisasi == 0) bg_colors = 'bg-warning text-black ';

                            if (realisasi == 0) bg_color = 'bg-warning text-black ';
                            else if (capaian < 70) bg_color = 'bg-danger text-white';
                            else if (capaian > 70) bg_color = 'bg-success';

                            template += "<tr>" +
                                "<td class='text-center " + bg_colors + "' >" + item.kode_urut + '.' + item.urut + "</td>" +
                                "<td class='text-black " + bg_colors + "' >" + item.uraian_parent + "</td>" +
                                "<td class='text-black text-bold " + bg_colors + "'>" + link + "</td>";

                            template += "<td class='text-center " + bg_colors + "'>" + target + "</td>";
                            template += "<td class='text-center " + bg_color + "'>" + realisasi + "</td>";
                            // template += "<th class='text-center " + bg_semester[indexSemester] + "'>"+capaian+"</th>";
                            var isExist = false;

                            //console.log(item.anggaran);
                            item.anggaran.forEach(function (itemAnggaran) {
                                if (($("#kategori").val() != 'IS' && $("#kategori").val() != 'IG')) periodeAnggaran = itemAnggaran.tahun;
                                else periodeAnggaran = itemAnggaran.tahun;

                                // console.log(periodeAnggaran);

                                if (periodeAnggaran == itemSemester.id_semester && itemAnggaran.id_unit == item.id_unit) {
                                    isExist = true;
                                    if (itemAnggaran.target_renstra == null) itemAnggaran.target_renstra = 0;
                                    if (itemAnggaran.realisasi_renstra == null) itemAnggaran.realisasi_renstra = 0;
                                    if (itemAnggaran.realisasi_renstra) anggaranCapaian = ((itemAnggaran.realisasi_renstra / itemAnggaran.target_renstra) * 100).toFixed(2);
                                    anggaranTarget = itemAnggaran.target_renstra;
                                    anggaranRealisasi = itemAnggaran.realisasi_renstra;
                                    //console.log(anggaranRealisasi +' '+ anggaranTarget +' '+ anggaranCapaian);
                                    jmlCapaianAnggaran[itemSemester.id_semester] += parseFloat(anggaranCapaian);
                                    if (item.id_detail_renstra = itemAnggaran.id_detail_renstra && anggaranCapaian) subCapaianAnggaran = parseFloat(parseFloat(subCapaianAnggaran) + parseFloat(anggaranCapaian));
                                    jmlTargetAnggaran[itemSemester.id_semester] += parseFloat(1);
                                    targetAnggaranSemester[itemSemester.id_semester] += parseFloat(itemAnggaran.target_renstra);
                                    realisasiAnggaranSemester[itemSemester.id_semester] += parseFloat(itemAnggaran.realisasi_renstra);
                                }
                            });
                            // console.log(subCapaianAnggaran);
                            /* item.anggaran.forEach(function (itemAnggaran) {
                                 if (itemAnggaran.id_semester == itemSemester.id_semester) {
                                     isExist = true;
                                     if (itemAnggaran.target_renstra == null) itemAnggaran.target_renstra = 0;
                                     if (itemAnggaran.realisasi_renstra == null) itemAnggaran.realisasi_renstra = 0;

                                     if (itemAnggaran.realisasi_renstra) anggaranCapaian= ((itemAnggaran.realisasi_renstra / itemAnggaran.target_renstra) * 100).toFixed(2);


                                     jmlCapaianAnggaran[itemSemester.id_semester] += parseFloat(anggaranCapaian);
                                     if(itemAnggaran.realisasi_renstra < itemAnggaran.target_renstra) bg_color = 'bg-danger text-white';
                                     else if(itemAnggaran.realisasi_renstra > 0 && itemAnggaran.target_renstra > 0 && (itemAnggaran.realisasi_renstra > itemAnggaran.target_renstra || itemAnggaran.realisasi_renstra==itemAnggaran.target_renstra)) bg_color = 'bg-success';
                                     else  bg_color = bg_semester[indexSemester];


                                 }
                             });*/
                            if (isExist == false) {
                                // template += "<td class='text-center " + bg_semester_group[indexSemester] + "'>-</td>";
                                // template += "<td class='text-center " + bg_semester_group[indexSemester] + "'>-</td>";
                            } else {
                                if (anggaranCapaian == 0) bg_color_ = 'bg-warning text-black ';

                                if (anggaranCapaian == 0) bg_color_ = 'bg-warning text-black ';
                                else if (anggaranCapaian < 70) bg_color_ = 'bg-danger text-white';
                                else if (anggaranCapaian > 70) bg_color_ = 'bg-success';
                                /*if (anggaranCapaian < 25 || subCapaianAnggaran < 100) bg_color_ = 'bg-danger text-white';
                                else bg_color_ = 'bg-success';*/
                                // else if (anggaranCapaian == 100 || anggaranCapaian > 100 || anggaranCapaian > 25 || subCapaianAnggaran) bg_color_ = 'bg-success';
                                // else bg_color_ = bg_semester_group[indexSemester];

                                template += "<td class='text-center " + bg_semester_group[indexSemester] + "'>" + formatCurrency(anggaranTarget, ",", ".") + "</td>";
                                template += "<td class='text-center text-black " + bg_color_ + "'>" + formatCurrency(anggaranRealisasi, ",", ".") + "</td>";
                            }

                        });
                        template += "</tr>";
                    }
                }
            });


            template += "</tbody><tfoot>" +
                "<th colspan='3'>RATA-RATA CAPAIAN</th>";
            semester.forEach(function (itemSemester, indexSemester) {
                console.log(jmlCapaian[itemSemester.id_semester] +' '+ itemSemester.id_semester);
                template += "<th class='text-center " + bg_semester[indexSemester] + "'></th>" +
                    "<th class='text-center " + bg_semester[indexSemester] + "'>" + parseFloat(jmlCapaian[itemSemester.id_semester] / indikator_kinerja.length).toFixed(2) + "%</th>";
                template += "<td></td><th class='text-center" + bg_semester[indexSemester] + "' >" + parseFloat(jmlCapaianAnggaran[itemSemester.id_semester] / indikator_kinerja.length).toFixed(2) + "%</th>";
            });
        }
        template += "</tfoot></table>" +
            "</div><div> " +
            "<span class='label label-warning'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span> " +
            "<small><i>*data belum tersedia</i></small>&nbsp;" +
            "<span class='label label-danger'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>" +
            "<small><i>*capaian < 70%</i></small>&nbsp;" +
            "<span class='label label-success'>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span>" +
            "<small><i>*capaian > 70%</i></small>&nbsp;" +
            "</div></div>";
        return template;
    }

    function templateProgram(program,label=null){
        var template = "<div class='table-responsive'><table class='table table-bordered table-striped'>";
        template += "<thead>" +
            "<tr>" +
            "<th rowspan='3' class='text-center' style='vertical-align: middle'>No</th>" +
            "<th rowspan='3' class='text-center' style='vertical-align: middle'>"+label+"</th>" +
            "<th rowspan='3' class='text-center' style='vertical-align: middle'>Indikator "+label+"</th>";
        semester.forEach(function (item, indexSemester){
            template += "<th colspan='4' class='text-center "+bg_semester[indexSemester]+"'>"+item.semester+"</th>";
        });
        template += "</tr>"+"<tr>";
        semester.forEach(function (item, indexSemester){
            template += "<th colspan='2' class='text-center "+bg_semester[indexSemester]+"'>Kinerja</th>";
            template += "<th colspan='2' class='text-center "+bg_semester[indexSemester]+"'>Anggaran</th>";
        });
        template += "</tr>"+"<tr>";
        semester.forEach(function (item, indexSemester){
            template += "<th colspan='2' class='text-center "+bg_semester[indexSemester]+"'>Kinerja</th>";
            template += "<th colspan='2' class='text-center "+bg_semester[indexSemester]+"'>Anggaran</th>";
            template += "<th colspan='2' class='text-center "+bg_semester[indexSemester]+"'>Prosentase Capaian</th>";
        });
        template += "</tr>"+"<tr>";
        semester.forEach(function (item, indexSemester){
            template += "<th class='text-center "+bg_semester[indexSemester]+"'>Target</th>";
            template += "<th class='text-center "+bg_semester[indexSemester]+"'>Realisasi</th>";
            template += "<th class='text-center "+bg_semester[indexSemester]+"'>Pagu</th>";
            template += "<th class='text-center "+bg_semester[indexSemester]+"'>Realisasi</th>";
            template += "<th class='text-center "+bg_semester[indexSemester]+"'>Kinerja</th>";
            template += "<th class='text-center "+bg_semester[indexSemester]+"'>Anggaran</th>";
        });
        template += "</tr>" +
            "</thead><tbody>";

        var jmlCapaian = {};
        var jmlCapaianAnggaran = {};
        var pembagi = 0;
        if(program) {
            program.forEach(function (item) {
                if(item.uraian_parent!=null || item.uraian_parent!='null') {
                    template += "<tr>" +
                        "<td class='text-center bg-grey-200'>" + item.urut + "</td>" +
                        "<td class='bg-grey-200'>" + item.uraian_parent + "</td>" +
                        "<td class='bg-grey-200'>" + item.uraian + "</td>" +
                        "<td class='bg-grey-200'>" + (item.definisi_operasional ? item.definisi_operasional : '-') + "</td>";
                    semester.forEach(function (itemSemester, indexSemester) {
                        if (!jmlCapaian[itemSemester.id_semester])
                            jmlCapaian[itemSemester.id_semester] = 0;
                        if (!jmlCapaianAnggaran[itemSemester.id_semester])
                            jmlCapaianAnggaran[itemSemester.id_semester] = 0;

                        var targetCapaian = "-";
                        var anggaranCapaian = "-";
                        var isExist = false;
                        item.semester.forEach(function (itemKinerja) {
                            if (itemKinerja.id_semester == itemSemester.id_semester) {
                                isExist = true;
                                if (itemKinerja.target_renstra == null) itemKinerja.target_renstra = 0;
                                if (itemKinerja.realisasi_renstra == null) itemKinerja.realisasi_renstra = 0;

                                if (itemKinerja.realisasi_renstra) targetCapaian = ((itemKinerja.realisasi_renstra / itemKinerja.target_renstra) * 100).toFixed(2);
                                else targetCapaian = 0;
                                jmlCapaian[itemSemester.id_semester] += parseFloat(targetCapaian);

                                template += "<td class='text-center " + bg_semester_group[indexSemester] + "'>" + itemKinerja.target_renstra + "</td>";
                                template += "<td class='text-center " + bg_semester_group[indexSemester] + "'>" + itemKinerja.realisasi_renstra + "</td>";
                            }
                        });
                        if (isExist == false) {
                            template += "<td class='text-center'>-</td>";
                            template += "<td class='text-center'>-</td>";
                        }
                        isExist = false;
                        item.anggaran.forEach(function (itemAnggaran) {
                            if (itemAnggaran.id_semester == itemSemester.id_semester) {
                                isExist = true;
                                if (itemAnggaran.target_renstra == null) itemAnggaran.target_renstra = 0;
                                if (itemAnggaran.realisasi_renstra == null) itemAnggaran.realisasi_renstra = 0;

                                if (itemAnggaran.realisasi_renstra) anggaranCapaian = ((itemAnggaran.realisasi_renstra / itemAnggaran.target_renstra) * 100).toFixed(2);
                                else anggaranCapaian = 0;

                                jmlCapaianAnggaran[itemSemester.id_semester] += parseFloat(anggaranCapaian);

                                template += "<td class='text-center " + bg_semester_group[indexSemester] + "'>" + formatCurrency(itemAnggaran.target_renstra, ",", ".") + "</td>";
                                template += "<td class='text-center " + bg_semester_group[indexSemester] + "'>" + formatCurrency(itemAnggaran.realisasi_renstra, ",", ".") + "</td>";
                            }
                        });
                        if (isExist == false) {
                            template += "<td class='text-center " + bg_semester_group[indexSemester] + "'>-</td>";
                            template += "<td class='text-center " + bg_semester_group[indexSemester] + "'>-</td>";
                        }

                        template += "<td class='text-center " + bg_semester_group[indexSemester] + "'>" + targetCapaian + "%</td>";
                        template += "<td class='text-center " + bg_semester_group[indexSemester] + "'>" + anggaranCapaian + "%</td>";
                        template += "<td class='text-center " + bg_semester_group[indexSemester] + "'></td>";
                        template += "<td class='text-center " + bg_semester_group[indexSemester] + "'></td>";
                    });
                    template += "</tr>";

                    item.kegiatan.forEach(function (itemKegiatan) {
                        template += "<tr>" +
                            "<td class='text-center'>" + itemKegiatan.urut + "</td>" +
                            "<td>" + itemKegiatan.uraian_parent + "</td>" +
                            "<td>" + itemKegiatan.uraian + "</td>" +
                            "<td>" + (itemKegiatan.definisi_operasional ? itemKegiatan.definisi_operasional : '-') + "</td>";
                        semester.forEach(function (itemSemester, indexSemester) {
                            if (!jmlCapaian[itemSemester.id_semester])
                                jmlCapaian[itemSemester.id_semester] = 0;
                            if (!jmlCapaianAnggaran[itemSemester.id_semester])
                                jmlCapaianAnggaran[itemSemester.id_semester] = 0;

                            var targetCapaian = "-";
                            var anggaranCapaian = "-";
                            var isExist = false;
                            itemKegiatan.semester.forEach(function (itemKinerja) {
                                if (itemKinerja.id_semester == itemSemester.id_semester) {
                                    isExist = true;
                                    targetCapaian = ((itemKinerja.realisasi_renstra / itemKinerja.target_renstra) * 100).toFixed(2);
                                    jmlCapaian[itemSemester.id_semester] += parseFloat(targetCapaian);

                                    template += "<td class='text-center " + bg_semester[indexSemester] + "'>" + itemKinerja.target_renstra + "</td>";
                                    template += "<td class='text-center " + bg_semester[indexSemester] + "'>" + itemKinerja.realisasi_renstra + "</td>";
                                }
                            });
                            if (isExist == false) {
                                template += "<td class='text-center " + bg_semester[indexSemester] + "'>-</td>";
                                template += "<td class='text-center " + bg_semester[indexSemester] + "'>-</td>";
                            }
                            isExist = false;
                            itemKegiatan.anggaran.forEach(function (itemAnggaran) {
                                if (itemAnggaran.id_semester == itemSemester.id_semester) {
                                    isExist = true;
                                    anggaranCapaian = ((itemAnggaran.realisasi_renstra / itemAnggaran.target_renstra) * 100).toFixed(2);
                                    jmlCapaianAnggaran[itemSemester.id_semester] += parseFloat(anggaranCapaian);

                                    template += "<td class='text-center " + bg_semester[indexSemester] + "'>" + formatCurrency(itemAnggaran.target_renstra, ",", ".") + "</td>";
                                    template += "<td class='text-center " + bg_semester[indexSemester] + "'>" + formatCurrency(itemAnggaran.realisasi_renstra, ",", ".") + "</td>";
                                }
                            });
                            if (isExist == false) {
                                template += "<td class='text-center " + bg_semester[indexSemester] + "'>-</td>";
                                template += "<td class='text-center " + bg_semester[indexSemester] + "'>-</td>";
                            }

                            template += "<td class='text-center " + bg_semester[indexSemester] + "'>" + targetCapaian + "%</td>";
                            template += "<td class='text-center " + bg_semester[indexSemester] + "'>" + anggaranCapaian + "%</td>";
                            template += "<td class='text-center " + bg_semester[indexSemester] + "'></td>";
                            template += "<td class='text-center " + bg_semester[indexSemester] + "'></td>";
                        });
                        template += "</tr>";
                        pembagi++;
                    });
                    pembagi++;
                }
            });
            template += "</tbody><tfoot>";

            template += "<tr>" +
                "<th colspan='4'>RATA-RATA CAPAIAN</th>";
            semester.forEach(function (item, indexSemester) {
                template += "<th class='text-center " + bg_semester[indexSemester] + "' colspan='4'></th>";
                template += "<th class='text-center " + bg_semester[indexSemester] + "'>" + parseFloat(jmlCapaian[item.id_semester] / pembagi).toFixed(2) + "%</th>";
                template += "<th class='text-center " + bg_semester[indexSemester] + "'>" + parseFloat(jmlCapaianAnggaran[item.id_semester] / pembagi).toFixed(2) + "%</th>";
                template += "<th class='text-center " + bg_semester[indexSemester] + "' colspan='2'></th>";
            });
            template += "</tr>";
        }

        template += "</tfoot></table></div>";
        return template;
    }

    function formatCurrency(amount, decimalSeparator, thousandsSeparator, nDecimalDigits){
        var num = parseFloat( amount );
        decimalSeparator = decimalSeparator || '.';
        thousandsSeparator = thousandsSeparator || ',';
        nDecimalDigits = nDecimalDigits == null? 2 : nDecimalDigits;
        var fixed = num.toFixed(nDecimalDigits);
        var parts = new RegExp('^(-?\\d{1,3})((?:\\d{3})+)(\\.(\\d{' + nDecimalDigits + '}))?$').exec(fixed);
        if(parts){
            return parts[1] + parts[2].replace(/\d{3}/g, thousandsSeparator + '$&') + (parts[4] ? decimalSeparator + parts[4] : '');
        }else{
            return fixed.replace('.', decimalSeparator);
        }
    }
    $(".btn-catatan-Kepala Daerah").on('click',function(){
        var id_detail = $("#formFilter [name='id_detail_renstra']").val();
        $("#modalFormRenstra [name='id_detail_renstra']").val(id_detail);
        $("#modalFormRenstra [name='tahun']").val($("#tahun").val());
        $("#modalFormRenstra").modal('show');
    });

    catatanwalikota = function(){
        var id_detail = $("#formFilter [name='id_detail_renstra']").val();
        $("#modalFormRenstra [name='id_detail_renstra']").val(id_detail);
        $("#modalFormRenstra [name='tahun']").val($("#tahun").val());
        $("#modalFormRenstra").modal('show');
    };

    $('#modalFormRenstra form').submit(function (e) {
        e.preventDefault();
        var formData = new FormData($('#modalFormRenstra form')[0]);
        $("#modalFormRenstra button").prop("disabled", true);
        $.ajax({
            url: base_url + "/sakip/progress/savewalikota",
            type: "post",
            processData: false,
            contentType: false,
            data: formData,
            success: function (response) {
                console.log(response);
                if(response.status === 'ok') {
                    $.toast({
                        heading: 'Success',
                        text: response.message,
                        showHideTransition: 'slide',
                        icon: 'success',
                        loaderBg: '#f96868',
                        position: 'top-right'
                    })
                }else{
                    $.toast({
                        heading: 'Danger',
                        text: response.message,
                        showHideTransition: 'slide',
                        icon: 'error',
                        loaderBg: '#f2a654',
                        position: 'top-right'
                    })
                }
                $("#modalFormRenstra").modal("hide");
               setTimeout(function (){
                   location.reload();
               }, 2000);
            },
            complete: function () {
                $("#modalFormRenstra button").prop("disabled", false);
            }
        })
    });
});
