$(document).ready(function () {
    $('.summernote').summernote({
        dialogsInBody: true,
        height: 100
    });

    $(".rupiah").maskMoney({thousands:'.', decimal:',', allowZero:true, prefix:'Rp ', precision:0});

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

    recursivedata = function(id_parent, urut, data){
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
                var target_anggaran='-', realisasi_anggaran='-',target_renstra='-',realisasi_renstra='-';
                if (value.is_indikator == 1) {
                    n++;
                    var urut_ik='';
                    /*if(value.urut_ik) urut_ik = value.urut_ik;
                    else urut_ik = (value.kode_urut_kategori?value.kode_urut_kategori:"");*/
                    urut_ik = (value.kode_urut_kategori ? value.kode_urut_kategori : "");
                    kode_urut = '<b><span class="text-black"> ' + urut + '#' + urut_ik + '.'+n+'</span></b>';

                    var kurut=urut + '#' + urut_ik;

                    var uraian =  value.uraian;
                } else {
                    i++;
                   // kode_urut = urut + '.' + i;
                    kode_urut = urut + '.' + value.urut;
                    target_renstra = ''; realisasi_renstra='';
                    var uraian =  value.uraian;
                    var bgcolor = '';
                }

                if(value.kategori!='MS') {
                    t += '<tr style="background-color: ' + value.bg_color + '" class="text-black">' +
                        '<td>' + kode_urut + '. </td>' +
                        '<td><span class="text-xs text-primary text-bold"><i>' + value.uraian_kategori + '.</i></span>' +
                        '</br>' + uraian + ' ' + infrpjmd + h + '</td>' +
                        '<td align="left">' + btnact + '</td>';

                    for (var tahun = $("#periode_mulai").val(); tahun <= $("#periode_selesai").val(); tahun++) {
                        if (value.anggaran) {
                            target_renstra='-';realisasi_renstra='-';
                            value.anggaran.forEach(function (item) {
                                if (item.tahun == tahun) {
                                    if((value.id_detail_renstra == item.id_detail_renstra) && value.is_indikator!=1 ){
                                        target_renstra = formatCurrency(item.target_renstra);
                                        realisasi_renstra = (item.realisasi_renstra == null ? '-' : formatCurrency(item.realisasi_renstra));
                                    }
                                }
                            });
                        }
                        t += '<td align="center" class="' + bgcolor + '">' + target_renstra + '</td>' +
                            '<td align="center" class="' + bgcolor + ' text-bold">' + realisasi_renstra + '</td>';
                    }
                    t += '<td>' + unitpj + '</td></tr>';
                }
                t += recursivedata(value.id_detail_renstra,kode_urut,data);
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
        var url = base_url + "/sakip/capaian/gridanggaran";
        var param = {
            "id_renstra":$("#id_tmp_renstra").val(),
            "id_unit":$("#id_unit").val(), "id_daerah":$("#id_daerah").val(),"kategori_unit":$("#kategori_unit").val(),
            "with_parent":1,"with_periode":1,"with_ik":1,
            'id_pemda':$("#id_pemda").val()
        };


        var req = $.post(url, param).done(function (data) {
            $("body").loading('stop');
            var t = '<table class="table table-condensed table-responsive" id="tb-sakip" width="100%">' +
                '<thead><tr><th rowspan="2">Kode</th>' +
                '<th rowspan="2">Uraian</th>' +
                '<th rowspan="2">&nbsp;</th>';
            for (var tahun = $("#periode_mulai").val(); tahun <= $("#periode_selesai").val(); tahun++)
            {
                t += '<th colspan="2">Anggaran ' + tahun + '</th>';
            }
            t +='<th rowspan="2">Pengampu</th></tr><tr>';
            for (var tahun = $("#periode_mulai").val(); tahun <= $("#periode_selesai").val(); tahun++) {
                t += '<th>Pagu</th><th>Realisasi</th>';
            }
            t +='</tr></thead><tbody>';
            var n = 0;
            if(data.length > 0) {
                $.each(data, function (key, value) {
                    if (value.id_parent == 0) {
                        n++;
                        var d = JSON.stringify(value).replace(/'/g, "\`");
                        var h = "<input type='hidden' value='" + d + "'/>";
                        var btnadd = '',btnact='';

                        /*t += '<tr style="background-color: '+value.bg_color+'" class="text-black">' +
                            '<td align="left"></td>' +
                            '<td>' + value.urut + '.</td>' +
                            '<td><span class="text-xs text-primary text-bold"><i>' + value.uraian_kategori + '</i>.</span> ' +
                            value.uraian + ' </td>';
                        for (var tahun = $("#periode_mulai").val(); tahun <= $("#periode_selesai").val(); tahun++) {
                            t +='<td></td><td></td>';
                        }
                        t +='<td></td></tr>';*/
                        t += recursivedata(value.id_detail_renstra, value.urut, data);
                    }
                });
            }

            t += '</tbody></table>';
            $('#div-sakip').html(t);

            var oTable = $('#tb-sakip').DataTable({
                dom: 'fl<"header">rtip',
                responsive: false,
                pageLength: 50,
                scrollX : true,
                "order": [],
                "columnDefs": [ {
                    "targets"  : 'no-sort',
                    "orderable": false,
                }],
                /*buttons: ['print', 'excelHtml5', 'pdfHtml5'],*/
                "footerCallback": function (row, data, start, end, display) {
                }
            });


        })
            .always(function () {

            });
    }

    $("#id_unit").change();

    $("#id_unit").on('change',function(){
        tabsakip();
    });
    $("#id_daerah").on('change',function(){
        tabsakip();
    });
    tabsakip();
});