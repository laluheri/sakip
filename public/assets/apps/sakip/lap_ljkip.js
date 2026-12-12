$(document).ready(function () {
    var periodeMulai = $("#periode_mulai").val();
    var periodeSelesai = $("#periode_selesai").val();
    $('.select2').each(function () {
        var dropdownParent = $(this).parents(".modal-content");
        if ($(this).parents(".modal-content").length > 0) {
            $(this).select2({dropdownParent: dropdownParent});
        } else {
            $(this).select2();
        }
    });
    recursivedata = function(id_parent, urut, data,misi){
        var t= '';
        var i=0, n=0,x=0;
        var kode_urut ='';
        $.each(data, function (key, value) {
            x++;
            if(id_parent == value.id_parent){
                var btnact ='', btnik='', btnadd='', infrpjmd='';
                var d = JSON.stringify(value).replace(/'/g, "\`");
                var h = "<input type='hidden' value='" + d + "'/>";

                var unitpj = "";
                if(value.id_rpjmd) infrpjmd += '<span class="badge badge-default">RPJMD</span>';
                if(value.unit_pj) {
                    var unit_list = value.unit_pj.split("----");
                    var separator =', ';
                    var j=0;
                    unit_list.forEach(function (item) {
                        j++;
                        var unit = item.split("#");
                        unitpj += unit[1];
                        if(j < unit_list.length) unitpj += separator;
                    });
                }
                var target_anggaran='-', realisasi_anggaran='-',target_renstra='-',realisasi_renstra='-',persen_kinerja='-',persen_anggaran='-';
                if (value.is_indikator == 1) {
                    n++;
                    var urut_ik='';
                    if(value.urut_ik) urut_ik = value.urut_ik;
                    else urut_ik = (value.kode_urut_kategori?value.kode_urut_kategori:"");
                    kode_urut = '<b><span class="text-black"> ' + urut + '#' + urut_ik + '.'+n+'</span></b>';

                    var kurut=urut + '#' + urut_ik;
                    var uraian =  value.uraian;
                } else {
                    i++;
                    kode_urut = urut + '.' + i;
                    target_renstra = ''; realisasi_renstra='';
                    var uraian =  value.uraian;
                    var bgcolor = '';
                }

                var kategori_lap = $("#kategori_lap").val();

                if(((kategori_lap=='iku'? (value.is_indikator==1 && (value.kategori=='IT' || value.kategori=='IK')):(value.kategori=='PR' || value.kategori=='KG' || value.kategori=='SK')))){
                    t += '<tr style="background-color: ' + value.bg_color + '" class="text-black">';
                      if(kategori_lap=='iku') {
                         t += '<td>' + value.uraian_parent + '. </td>' +
                          '<td>' + uraian + '</td>';
                      } else  t += '<td>' + value.uraian + '. </td>';
                    var target_anggaran = '-', realisasi_anggaran = '-', target_renstra = '-', realisasi_renstra = '-';
                    //var mulai = $("#tahun").val()-1;
                    var mulai = $("#tahun").val();
                    for (var tahun = mulai; tahun <= $("#tahun").val(); tahun++) {
                    //for (var tahun = $("#periode_mulai").val(); tahun <= $("#periode_selesai").val(); tahun++) {
                        if (value.kinerja) {
                            target_renstra = '-';
                            realisasi_renstra = '-';
                            persen_kinerja ='-';
                            value.kinerja.forEach(function (item) {
                                if (value.is_indikator == 1) {
                                    if (item.tahun == tahun && item.id_semester==null) {
                                        target_renstra = (item.target_renstra == null ? '-' : parseFloat(item.target_renstra).toFixed(2));
                                        realisasi_renstra = (item.realisasi_renstra == null ? '-' : parseFloat(item.realisasi_renstra).toFixed(2));
                                        persen_kinerja = (item.realisasi_renstra == null ? '-' : parseFloat(parseFloat(item.realisasi_renstra/item.target_renstra)*100).toFixed(2));
                                    }
                                }else{
                                    if (item.tahun == tahun) {
                                        target_renstra = (item.target_renstra == null ? '-' : parseFloat(item.target_renstra).toFixed(2));
                                        realisasi_renstra = (item.realisasi_renstra == null ? '-' : parseFloat(item.realisasi_renstra).toFixed(2));
                                        persen_kinerja = (item.realisasi_renstra == null ? '-' : parseFloat(parseFloat(item.realisasi_renstra/item.target_renstra)*100).toFixed(2));
                                    }
                                }
                            });
                        }
                        t += '<td align="center" class="' + bgcolor + '">' + target_renstra + '</td>' +
                            '<td align="center" class="' + bgcolor + ' text-bold">' + realisasi_renstra + '</td>' +
                           '<td align="center" class="' + bgcolor + ' text-bold">' + persen_kinerja + '</td>';
                        if (value.anggaran) {
                            value.anggaran.forEach(function (item) {
                                target_anggaran = '-';
                                realisasi_anggaran = '-';
                                persen_anggaran ='-';
                                if (item.tahun == tahun) {
                                    //if ((value.id_parent == item.id_detail_renstra) && item.tahun == tahun) {
                                        target_anggaran = formatCurrency(item.target_renstra);
                                        realisasi_anggaran = (item.realisasi_renstra == null ? '-' : formatCurrency(item.realisasi_renstra));
                                        persen_anggaran = (item.realisasi_renstra == null ? '-' : parseFloat(parseFloat(item.realisasi_renstra/item.target_renstra)*100).toFixed(2));
                                  //  }
                                }
                            });
                        }
                        t += '<td align="center" class="' + bgcolor + '">' + target_anggaran + '</td>' +
                            '<td align="center" class="' + bgcolor + ' text-bold">' + realisasi_anggaran + '</td>' +
                            '<td align="center" class="' + bgcolor + ' text-bold">' + persen_anggaran + '</td>';
                    }
                    if(kategori_lap=="iku")  {
                        t += '<td>' + unitpj + '</td><td></td><td></td>';
                    }
                    t += '</tr>';
                }
                t += recursivedata(value.id_detail_renstra,kode_urut,data,misi);
            }
        });
        return t;
    }

    tabsakip = function () {
        $("body").loading('start');
        if($("#id_unit").val()){
            $("[name='id_unit']").val($("#id_unit").val());
        }

        if($("#kategori_unit").val()=='pemda') $(".opd").hide();
        else $(".opd").show();

        $('#div-sakip').html("");
        if ($.fn.DataTable.isDataTable("table.display")) $("table.display").DataTable().destroy();
        var url = base_url + "/sakip/laporan/grid";
        var param = {
            "id_renstra":$("#id_tmp_renstra").val(),
            "id_unit":$("#id_unit").val(), "id_daerah":1,
            "with_parent":1,"with_periode":1,"with_ik":1,'with_kinerja':1,
            'id_pemda':$("#id_pemda").val()
        };

        var kategori_lap = $("#kategori_lap").val();
        var req = $.post(url, param).done(function (data) {
            $("body").loading('stop');
            var t = '<table class="table table-condensed table-responsive" id="tb-sakip" width="100%">' +
                '<thead><tr><th rowspan="3">'+(kategori_lap=="iku"?'Tujuan/Sasaran':'Program/kegiatan')+'</th>';
             if(kategori_lap=="iku")   t +='<th rowspan="3">Indikator Kinerja</th>' ;
           // var mulai = $("#tahun").val()-1;
            var mulai = $("#tahun").val();
            for (var tahun = mulai; tahun <= $("#tahun").val(); tahun++) {
                t += '<th colspan="3" align="center" class="text-black">' + tahun + '</th>';
            }
            if(kategori_lap=="iku")  {
                t +='<th rowspan="3">Kategori</th><th rowspan="3">Target Akhir Tahun</th>';
                t +='<th rowspan="3">Analisis Keberhasilan/Kegagalan</th>' ;
            }

            t += '</tr><tr>';

            //for (var tahun = $("#periode_mulai").val(); tahun <= $("#periode_selesai").val(); tahun++) {

            for (var tahun = mulai; tahun <= $("#tahun").val(); tahun++) {
                t += '<th colspan="3" align="center">Kinerja</th>';
                t += '<th colspan="3" align="centers">Anggaran</th>';
            }
            t +='</tr><tr>';

            for (var tahun = mulai; tahun <= $("#tahun").val(); tahun++) {
                t += '<th>Target</th><th>Realisasi</th><th>% Capaian</th>';
               t += '<th>Pagu</th><th>Realisasi</th><th>% Capaian</th>';
            }
            t +='</tr></thead><tbody>';
            var n = 0,flag=[],misi=[];
            if(data.length > 0) {
                for(var i = 0; i < data.length; i++){
                    if( data[i].kategori_unit=='pemda' && data[i].kategori == 'MS'){
                        if (flag[data[i].id_detail_renstra]) continue;
                        flag[data[i].id_detail_renstra] = true;
                        misi.push(data[i].id_detail_renstra);
                    }else {
                        if (data[i].kategori == 'TJ' && data[i].id_rpjmd != null && data[i].id_rpjmd != '') {
                            if (flag[data[i].id_parent]) continue;
                            flag[data[i].id_parent] = true;
                            misi.push(data[i].id_parent);
                        }
                    }
                }
                $.each(data, function (key, value) {
                        if (value.kategori == 'TJ') {
                            t += recursivedata(value.id_detail_renstra, value.urut, data,misi);
                        }
                });
            }

            t += '</tbody></table>';
            $('#div-sakip').html(t);

            var oTable = $('#tb-sakip').DataTable({
                dom: 'Bfl<"header">rtip',
                responsive: false,
                pageLength: 50,
                scrollX : true,
                rowsGroup:[0],
                "order": [],
                "columnDefs": [ {
                    "targets"  : 'no-sort',
                    "orderable": false,
                }],
                buttons: ['print', 'excelHtml5', 'pdfHtml5'],
                "footerCallback": function (row, data, start, end, display) {
                }
            });

        })
            .always(function () {

            });
    }

    tabsakip();

    $("#id_unit").on('change',function(){
        tabsakip();
    });
    $("#tahun").on('change',function(){
        tabsakip();
    });
    $("#id_daerah").on('change',function(){
        tabsakip();
    });

});