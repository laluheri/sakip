$(document).ready(function () {
    $('.select2').each(function () {
        var dropdownParent = $(this).parents(".modal-content");
        if ($(this).parents(".modal-content").length > 0) {
            $(this).select2({dropdownParent: dropdownParent});
        } else {
            $(this).select2();
        }
    });

    $(".rupiah").maskMoney({allowZero:true, prefix:'Rp', precision:0});

    var periodeMulai = $("#periode_mulai").val();
    var periodeSelesai = $("#periode_selesai").val();
    var periodeCurrent = $("#periode_current").val();
    var semesterCurrent = $("#semester_current").val();
    var cbulan = $("#cmbbulan").val();

    $('#modalFormAnggaran').on('hidden.bs.modal', function (e) {
        $("#modalFormAnggaran form")[0].reset();
        $('#modalFormAnggaran form [name="id_detail_renstra"]').val("");
        $('#modalFormAnggaran form [name="id_anggaran_renstra"]').val("");
        $('#modalFormAnggaran form [name="id_parent"]').val("");
        $('#modalFormAnggaran form [name="id_semester"]').val("");
        $('#modalFormAnggaran form [name="tahun"]').val("");
        $("#modalFormAnggaran .modal-title").html("Tambah Sasaran");
    });
    $('#modalFormAnggaran form').submit(function (e) {
        e.preventDefault();
        $("body").loading('start');
        $("#modalFormAnggaran form input.rupiah").val(function (){
            return $(this).maskMoney('unmasked')[0];
        });

        var formData = new FormData($('#modalFormAnggaran form')[0]);
        $("#modalFormAnggaran button").prop("disabled", true);
        $.ajax({
            url: base_url + "/sakip/progress/saveanggaran",
            type: "post",
            processData: false,
            contentType: false,
            data: formData,
            success: function (response) {
                $("body").loading('stop');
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
                $("#modalFormAnggaran").modal("hide");
                tabsakip(currentTahun);
            },
            complete: function () {
                $("#modalFormAnggaran button").prop("disabled", false);
                $("#modalFormAnggaran form input.rupiah").maskMoney('mask');
            }
        })
    });
    var currentTahun = periodeCurrent;
    $(".nav-tabs-tahun li").click(function (){
        var tahun = $(this).data("tahun");
        currentTahun = tahun;
        tabsakip(tahun);
    });


    var dTable = {};
    for(var i=periodeMulai; i<=periodeSelesai; i++){
        dTable[i] = {};
    }
    tabsakip(currentTahun);
    formindikator =  function(obj){
        if($("#id_unit").val()==null) $("#id_unit").val($("#id_tmp_unit").val());
        $(".progress-bulanan").hide();
        var cbulan = $("#cmbbulan").val();
        for (var key in obj) {
            try {
                $('#modalFormAnggaran .lbl-'+key).html(obj[key]);
                $('#modalFormAnggaran [name="'+key+'"]').val(obj[key]);
            } catch (err) {
            }
        }

        if($("#cmbbulan").val()=="") $(".progress-bulanan").show();
        else {
            $(".progress-bulanan").hide();
            $(".progress-"+cbulan).show();
        }

        $("#modalFormAnggaran [name='id_unit']").val($("#id_unit").val());
        if(obj.anggaran) {
            obj.anggaran.forEach(function (item) {
                if(item.anggaran_bulan) {
                    var kinerjabulan = item.anggaran_bulan.split("----");

                    kinerjabulan.forEach(function (itembulan) {
                        var k = itembulan.split("|");
                        $('#modalFormAnggaran form [name="realisasi_bulan['+k[0]+']"]').val(k[1]);
                        $('#modalFormAnggaran form [name="target_bulan['+k[0]+']"]').val(k[4]);
                        $('#modalFormAnggaran form [name="catatan_bulan['+k[0]+']"]').val(k[2]);
                    });
                }
                $('#modalFormAnggaran form [name="id_anggaran_renstra"]').val(item.id_anggaran_renstra);
                $('#modalFormAnggaran form [name="target_renstra"]').val(item.target_renstra);
                $('#modalFormAnggaran form [name="realisasi_renstra"]').val(item.realisasi_renstra);
            });
        }
        $("#modalFormAnggaran form input.rupiah").maskMoney('mask');
        hitungRealisasiTahun();
    }

    hitungRealisasiTahun = function(){
        $("#modalFormAnggaran form input.rupiah").val(function (){
            return $(this).maskMoney('unmasked')[0];
        });
        var total_realisasi =0;
        for(var j = 1; j < 13; j++){
            total_realisasi += parseFloat($("#modalFormAnggaran [name='realisasi_bulan["+j+"]']").val());
        }
        $("#modalFormAnggaran [name='realisasi_renstra']").val(total_realisasi);
        $("#modalFormAnggaran form input.rupiah").maskMoney('mask');
    }

    recursivedata = function(id_parent, urut, data,tahun,cbulan){
        var t= '';
        var i=0, n=0,x=0;
        var kode_urut ='';
        $.each(data, function (key, value) {
            x++;
            if(id_parent == value.id_parent){
                var btnact ='',  infrpjmd='';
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
                var target_renstra='-',realisasi_renstra='-';
                if (value.is_indikator == 1 ) {
                    n++;
                    var urut_ik='';
                    /* if(value.urut_ik) urut_ik = value.urut_ik;
                     else urut_ik = (value.kode_urut_kategori?value.kode_urut_kategori:"");*/
                    urut_ik = (value.kode_urut_kategori ? value.kode_urut_kategori : "");
                    kode_urut = '<b><span class="text-black"> ' + urut + '#' + urut_ik + '.'+n+'</span></b>';
                    var kurut=urut + '#' + urut_ik;
                    var uraian =  value.uraian;
                } else {
                    i++;
                    //kode_urut = urut + '.' + i;
                    kode_urut = urut + '.' + value.urut;
                    target_renstra = ''; realisasi_renstra='';

                    var bgcolor = '';
                    if(value.kategori=='SK' && value.is_aktif_renstra==1) {
                        var className = "btn-edit";
                        if($("#idtmpprogress").val()==1){
                            className = "btn-edit";
                        }else{
                            className = "";
                        }
                        btnact += "<button class='btn btn-icon btn-default text-danger "+className+"' "+(className==''?"disabled":"")+" data-kode_urut='" + kode_urut + "' data-id='" + value.id_detail_renstra + "' data-urut='" + i + "' data-tahun='" + tahun + "' data-id_semester='" + semester + "' data-toggle='tooltip' title='Edit Capaian'><i class='fa fa-edit'></i></button>";
                        var uraian = ' <a href="#" class=\''+className+' text-black\' data-kode_urut="' + kode_urut + '" data-id="' + value.id_detail_renstra + '" data-urut="' + i + '"  data-tahun="' + tahun + '" data-id_semester="' + semester + '"><span style="border-bottom:dashed 1px #999999">' + value.uraian + '</span></a>';
                    }else var uraian =  value.uraian;
                }

                if((value.kategori_unit!='pemda' && (value.kategori=='PR'||  value.kategori=='KG' || value.kategori=='SK')) ||  (value.kategori_unit=='pemda' && value.kategori!='MS')) {
                    t += '<tr style="background-color: ' + value.bg_color + '" class="text-black">' +
                        '<td>' + kode_urut + '. </td>' +
                        '<td><span class="text-xs text-primary text-bold"><i>' + value.uraian_kategori + '.</i></span>' +
                        '</br>' + uraian + ' ' + infrpjmd + h + '</td>' +
                        '<td align="left">' + btnact + '</td>';


                    if (value.anggaran) {
                        value.anggaran.forEach(function (item) {
                            target_renstra = 0; realisasi_renstra=0;
                            if (item.tahun == tahun) {

                                if((value.id_detail_renstra == item.id_detail_renstra) ) {
                                    target_renstra = formatCurrency(item.target_renstra);
                                    realisasi_renstra = (item.realisasi_renstra == null ? '-' : formatCurrency(item.realisasi_renstra));
                                }

                            }
                        });
                    }
                    t += '<td align="center" class="' + bgcolor + '">' + target_renstra + '</td>';
                    if(cbulan=='') {
                        for (var j = 1; j < 13; j++) {
                            realisasi_renstra = '-';
                            if (value.anggaran) {
                                value.anggaran.forEach(function (item) {
                                    if (item.tahun == tahun && (item.id_semester == '' || item.id_semester == null)) {
                                        if (item.anggaran_bulan) {
                                            var kinerjabulan = item.anggaran_bulan.split("----");
                                            kinerjabulan.forEach(function (itembulan) {
                                                var k = itembulan.split("|");
                                                if (k[0] == j) realisasi_renstra = (k[1] == null ? '-' : formatCurrency(k[1]));
                                            });
                                        }

                                    }
                                })
                            }
                            t += '<td align="center" class="' + bgcolor + '">' + realisasi_renstra + '</td>';
                        }
                    }else{
                        realisasi_renstra = '-';
                        var catatan='';
                        if (value.anggaran) {
                            value.anggaran.forEach(function (item) {
                                if (item.tahun == tahun && (item.id_semester == '' || item.id_semester == null)) {
                                    if (item.anggaran_bulan) {
                                        var kinerjabulan = item.anggaran_bulan.split("----");
                                        kinerjabulan.forEach(function (itembulan) {
                                            var k = itembulan.split("|");
                                            if (k[0] == cbulan) {
                                                realisasi_renstra = (k[1] == null ? '-' : formatCurrency(k[1]));
                                                catatan = (k[2] != null ? k[2] : '-');
                                            }
                                        });
                                    }

                                }
                            })
                        }
                        t += '<td align="center" class="' + bgcolor + '">' + realisasi_renstra + '</td>';
                        /*for (var j = 1; j < 13; j++) {
                            realisasi_renstra = '-';
                            if (j == cbulan) {
                                if (value.anggaran) {
                                    value.anggaran.forEach(function (item) {
                                        if (item.tahun == tahun && (item.id_semester == '' || item.id_semester == null) && item.id_detail_renstra==value.id_detail_renstra) {
                                            if (item.anggaran_bulan) {
                                                var kinerjabulan = item.anggaran_bulan.split("----");
                                                kinerjabulan.forEach(function (itembulan) {
                                                    var k = itembulan.split("|");
                                                    console.log(j + ' ' + item.id_detail_renstra +' '+ value.id_detail_renstra )
                                                    if (k[0] == j && j == cbulan && item.id_detail_renstra==value.id_detail_renstra) {
                                                        realisasi_renstra = (k[1] == null ? '-' : formatCurrency(k[1]));
                                                        t += '<td align="center" class="' + bgcolor + '">' + realisasi_renstra + '</td>';
                                                    }
                                                });
                                            }

                                        }
                                    })
                                }

                            }
                        }*/
                        t += '<td align="center" class="' + bgcolor + '">' + catatan + '</td>';
                    }

                    t += '</tr>';
                }
                t += recursivedata(value.id_detail_renstra,kode_urut,data,tahun,cbulan);
            }
        });
        return t;
    }

    function tabsakip (tahun) {
        $("body").loading('start');
        $('#table'+tahun).html("");
        if($("#id_unit").val()){
            $("[name='id_unit']").val($("#id_unit").val());
        }
        if ($.fn.DataTable.isDataTable("table.display")) $("table.display").DataTable().destroy();
        var url = base_url + "/sakip/capaian/gridanggaran";
        var param = {
            "id_renstra":$("#id_tmp_renstra").val(),
            "id_unit":$("#id_unit").val(), "id_daerah":$("#id_daerah").val(),"kategori_unit":$("#kategori_unit").val(),
            "with_parent":1,"with_periode":1,"with_ik":1,
            'id_pemda':$("#id_pemda").val(), 'tahun':tahun
        };

        var req = $.post(url, param).done(function (data) {
            $("body").loading('stop');
            var t = '<table class="table table-condensed table-responsive" id="tableMisi'+tahun+'" width="100%">' +
                '<thead><tr><th rowspan="2">Kode</th>' +
                '<th rowspan="2">Uraian</th>' +
                '<th rowspan="2">&nbsp;</th>';
            var cbulan = $("#cmbbulan").val();
            if($("#cmbbulan").val()=="") {
                t += '<th colspan="13">Anggaran ' + tahun + '</th></tr>' +
                    '<tr><th>Pagu</th>';
                for (var j = 1; j < 13; j++) {
                    t += '<th align="center">Bln ' + j + '</th>';
                }
                ;
            }else{
                t += '<th colspan="3">Anggaran ' + tahun + ' Bulan '+cbulan+'</th></tr>' +
                    '<tr><th>Pagu</th>';
                t += '<th align="center">Realisasi </th>';
                t += '<th align="center">Catatan Kepala Daerah</th>';
            }
            t +='</tr></thead><tbody>';
            var n = 0;
            if(data.length > 0) {
                $.each(data, function (key, value) {
                    if (value.id_parent == 0) {
                        t += recursivedata(value.id_detail_renstra, value.urut, data,tahun,cbulan);
                    }
                });
            }

            t += '</tbody></table>';
            $('#table'+tahun+"").html(t);
            dTable[tahun] = $('#tableMisi'+tahun).DataTable({
                // dom: 'fl<"header">rtip',
                // responsive: true,
                dom: "<'row'<'col-sm-6'l><'col-sm-6'f>><'table-responsive'tr><'row'<'col-sm-5'i><'col-sm-7'p>>",
                pageLength: 50,
                "order": [],
                "columnDefs": [ {
                    "targets"  : 'no-sort',
                    "orderable": false,
                }],
                "footerCallback": function (row, data, start, end, display) {
                }
            });
            $(document).on("click", ".btn-edit", function () {
                var tr = $(this).parents("tr").hasClass("child") ? $(this).parents("tr").prev(): $(this).parents("tr");
                // var aData = oTable.row(tr).data();
                var d = $(this).closest('tr').find('input[type="hidden"]').val();
                var obj = JSON.parse(d);

                formindikator(obj);

                $('#modalFormAnggaran .lbl-kode_urut').html($(this).data('kode_urut'));
                $("#modalFormAnggaran [name='id_unit']").val($("#id_unit").val());
                $('#modalFormAnggaran [name="kode_urut"]').val($(this).data('kode_urut'));
                $('#modalFormAnggaran [name="urut"]').val($(this).data('urut'));
                $('#modalFormAnggaran [name="tahun"]').val($(this).data('tahun'));
                $('#modalFormAnggaran .lbl-judul').html('Edit Pagu '+ obj.kategori);

                $("#modalFormAnggaran").modal("show");
            });
        });
    }

    var param = {
        kategori :'VS',
        id_unit:$("#id_pemda").val(),
        id_daerah:$("#id_daerah").val()
    }

    renstraaktif(param);

    $("#id_unit").on('change',function(){
        tabsakip(currentTahun);
    });

    $("#cmbbulan").on('change',function(){
        tabsakip(currentTahun);
    });

    $("#id_daerah").on('change',function(){
        tabsakip(currentTahun);
    })

});
