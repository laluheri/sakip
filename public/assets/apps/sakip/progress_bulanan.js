$(document).ready(function () {
    $('.select2').each(function () {
        var dropdownParent = $(this).parents(".modal-content");
        if ($(this).parents(".modal-content").length > 0) {
            $(this).select2({dropdownParent: dropdownParent});
        } else {
            $(this).select2();
        }
    });

    var periodeMulai = $("#periode_mulai").val();
    var periodeSelesai = $("#periode_selesai").val();
    var periodeCurrent = $("#periode_current").val();
    var semesterCurrent = $("#semester_current").val();
    var currentTahun = periodeCurrent;

    var semester = '';
    $("#semester").remove();

    $('#modalFormRenstra').on('hidden.bs.modal', function (e) {
        $("#modalFormRenstra form")[0].reset();
        $('#modalFormRenstra form [name="id_detail_renstra"]').val("");
        $('#modalFormRenstra form [name="id_kinerja_renstra"]').val("");
        $('#modalFormRenstra form [name="id_parent"]').val("");
        $('#modalFormRenstra form [name="id_semester"]').val("");
        $('#modalFormRenstra form [name="tahun"]').val("");
        $("#modalFormRenstra .modal-title").html("Tambah Realisasi");
    });

    $('#modalFormRenstra form').submit(function (e) {
        e.preventDefault();
        var formData = new FormData($('#modalFormRenstra form')[0]);
        $("#modalFormRenstra button").prop("disabled", true);
        $.ajax({
            url: base_url + "/sakip/progress/savebulanan",
            type: "post",
            processData: false,
            contentType: false,
            data: formData,
            success: function (response) {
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
                tabsakip(currentTahun);
            },
            complete: function () {
                $("#modalFormRenstra button").prop("disabled", false);
            }
        })
    });

    $(".nav-tabs-tahun li").click(function (e){
        e.preventDefault();
        //$(this).tab('show');
        var tahun = $(this).data("tahun");
        currentTahun = tahun;
        tabsakip(tahun);
    });

    hitungRealisasiTahun = function(){
        var total_realisasi =0;
        var total_rata =0;
        var total_akhir=0;
        for(var j = 1; j < 13; j++){
            total_realisasi += parseFloat($("#modalFormRenstra [name='realisasi_bulan["+j+"]']").val());
            if(j==12) total_akhir = parseFloat($("#modalFormRenstra [name='realisasi_bulan["+j+"]']").val());
        }
        total_rata = parseFloat(total_realisasi/12);
        var konsolidasi = $("#modalFormRenstra [name='konsolidasi']").val();
       /* if(konsolidasi=='last')  $("#modalFormRenstra [name='realisasi_renstra']").val(total_akhir);
        else if(konsolidasi=='avg') $("#modalFormRenstra [name='realisasi_renstra']").val(total_rata);
        else $("#modalFormRenstra [name='realisasi_renstra']").val(total_realisasi);*/
    }

    var dTable = {};
    var cbulan = $("#cmbbulan").val();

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
                $('#modalFormRenstra .lbl-'+key).html(obj[key]);
                $('#modalFormRenstra [name="'+key+'"]').val(obj[key]);
            } catch (err) {
            }
        }
        $('#modalFormRenstra [name="konsolidasi_keterangan"]').val(konsolidasiKeterangan(obj["konsolidasi"]));

        if($("#cmbbulan").val()=="") $(".progress-bulanan").show();
        else {
            $(".progress-bulanan").hide();
            $(".progress-"+cbulan).show();
        }
       /* if(obj.kategori=='IP'){
            $(".target-pr").show();
            $(".target-sk").hide();
        }else{
            $(".target-pr").hide();
            $(".target-sk").show();
        }*/

        if(obj.kinerja) {
            obj.kinerja.forEach(function (item) {
                if(item.id_semester==null || item.id_semester==''){
                    if(item.kinerja_bulan) {
                        var kinerjabulan = item.kinerja_bulan.split("----");

                        kinerjabulan.forEach(function (itembulan) {
                            var k = itembulan.split("|");
                            $('#modalFormRenstra form [name="realisasi_bulan['+k[0]+']"]').val(k[1]);
                            $('#modalFormRenstra form [name="catatan_bulan['+k[0]+']"]').val(k[2]);
                            $('#modalFormRenstra form [name="pendorong_bulan['+k[0]+']"]').val(k[4]);
                            $('#modalFormRenstra form [name="penghambat_bulan['+k[0]+']"]').val(k[5]);
                        });
                    }
                   // $('#modalFormRenstra form [name="id_kinerja_renstra"]').val(item.id_kinerja_renstra);
                    $('#modalFormRenstra form [name="target_renstra"]').val(item.target_renstra);
                    $('#modalFormRenstra form [name="realisasi_renstra"]').val(item.realisasi_renstra);
                }
            });
        }
        hitungRealisasiTahun();
    }

    konsolidasiKeterangan = function (konsolidasi){
        switch (konsolidasi){
            case 'avg': return "Rata-rata";
            case 'last': return "Hasil Akhir";
            case 'sum': return "Penjumlahan";
        }
        return "";
    }

    recursivedata = function(id_parent, urut, data,tahun,semester,cbulan){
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
                var target_anggaran='-', realisasi_anggaran='-',target_renstra='-',realisasi_renstra='-', targets=0;
                if(value.id_rpjmd) infrpjmd += '<span class="badge badge-default">RPJMD</span>';
                if(value.unit_pj) {
                    var unit_list = value.unit_pj.split(",");
                    var separator =', ';
                    var j=0;
                    unit_list.forEach(function (item) {
                        j++;
                        var unit = item.split("#");
                        unitpj += unit[1];
                        if(j < unit_list.length) unitpj += separator;
                    });
                }

                if (value.kinerja) {
                    value.kinerja.forEach(function (item) {
                        console.log(parseFloat(item.target_renstra));
                        var idkinerja=tahun+value.id_detail_renstra;
                        if (item.tahun == tahun && (item.id_kinerja_renstra==idkinerja || item.id_semester==null)) {
                            target_renstra =  (item.target_renstra!=null?parseFloat(item.target_renstra).toFixed(2):'0');
                            //targets = parseFloat(parseFloat(targets) + parseFloat(item.target_renstra)).toFixed(2);
                            targets =  (item.target_renstra!=null?parseFloat(item.target_renstra).toFixed(2):'0');
                            realisasi_renstra = (item.realisasi_renstra!=null?parseFloat(item.realisasi_renstra).toFixed(2):'-');
                        }
                    })
                }


                if (value.is_indikator == 1) {
                    n++;
                    var urut_ik='';
                    urut_ik = (value.kode_urut_kategori ? value.kode_urut_kategori : "");
                    kode_urut = '<b><span class="text-black"> ' + urut + '#' + urut_ik + '.'+n+'</span></b>';
                    var kurut=urut + '#' + urut_ik;
                    if (value.is_aktif_renstra == 1) {
                        // if(value.kategori!='IG' && value.kategori!='IS') {
                        if (targets != '-') btnact += "<button class='btn btn-icon btn-default text-danger btn-edit' data-kode_urut='" + kurut + "' data-id='" + value.id_detail_renstra + "' data-urut='" + n + "' data-tahun='" + tahun + "' data-id_semester='" + semester + "' data-toggle='tooltip' title='Edit Capaian'><i class='fa fa-edit'></i></button>";
                        // }
                        var uraian = ' <a href="#" class=\'btn-edit text-black\' data-kode_urut="' + kurut + '" data-id="' + value.id_detail_renstra + '" data-urut="' + n + '"  data-tahun="' + tahun + '" data-id_semester="' + semester + '"><span style="border-bottom:dashed 1px #999999">' + value.uraian + '</span></a>';
                    }else var uraian = value.uraian;
                } else {
                    i++;
                    kode_urut = urut + '.' + value.urut;
                    targets='';
                    target_renstra = ''; realisasi_renstra='';
                    var uraian =  value.uraian;
                    var bgcolor = '';
                }

                if(value.kategori!='MS') {
                    if(value.id_detail_renstra=='2016_2021_P011_1_IS_001') console.log(tahun + target_renstra);
                    t += '<tr style="background-color: ' + value.bg_color + '" class="text-black">' +
                        '<td>' + kode_urut + '. </td>' +
                        '<td><span class="text-xs text-primary text-bold"><i>' + value.uraian_kategori + '.</i></span>' +
                        '</br>' + uraian + ' ' + infrpjmd + h + '</td>' +
                        '<td align="left">' + btnact + '</td>';

                    t += '<td align="center" class="' + bgcolor + '">' + targets + '</td>';

                    if(cbulan=='') {
                        for (var j = 1; j < 13; j++) {
                            realisasi_renstra = '-';
                            if (value.kinerja) {
                                value.kinerja.forEach(function (item) {
                                    if (item.tahun == tahun && (item.id_semester == '' || item.id_semester == null)) {
                                        if (item.kinerja_bulan) {
                                            var kinerjabulan = item.kinerja_bulan.split("----");

                                            kinerjabulan.forEach(function (itembulan) {
                                                var k = itembulan.split("|");
                                                if (k[0] == j) realisasi_renstra = (k[1] != null ? parseFloat(k[1]).toFixed(2) : '-');
                                            });
                                        }

                                    }
                                })
                            }
                            t += '<td align="center" class="' + bgcolor + '">' + realisasi_renstra + '</td>';
                        }
                    }else{
                        realisasi_renstra = '-';
                        var pendorong='', penghambat='',catatan='';
                        if (value.kinerja) {
                            value.kinerja.forEach(function (item) {
                                if (item.tahun == tahun && (item.id_semester == '' || item.id_semester == null)) {
                                    if (item.kinerja_bulan) {
                                        var kinerjabulan = item.kinerja_bulan.split("----");

                                        kinerjabulan.forEach(function (itembulan) {
                                            var k = itembulan.split("|");
                                            if (k[0] == cbulan) {
                                                realisasi_renstra = (k[1] != null ? parseFloat(k[1]).toFixed(2) : '-');
                                                catatan = (k[2] != null ? k[2] : '-');
                                                pendorong = (k[4] != null ? k[4] : '-');
                                                penghambat = (k[5] != null ? k[5] : '-');
                                            }
                                        });
                                    }

                                }
                            })
                        }
                        t += '<td align="center" class="' + bgcolor + '">' + realisasi_renstra + '</td>';
                        t += '<td align="center" class="' + bgcolor + '">' + penghambat + '</td>';
                        t += '<td align="center" class="' + bgcolor + '">' + pendorong + '</td>';
                        t += '<td align="center" class="' + bgcolor + '">' + catatan + '</td>';
                    }
                    //t += '<td align="center" class="' + bgcolor + '">' + realisasi_renstra + '</td>';

                    t += '</tr>';
                }
                t += recursivedata(value.id_detail_renstra,kode_urut,data,tahun,semester,cbulan);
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
        var url = base_url + "/sakip/capaian/grid";
        var param = {
            "id_renstra":$("#id_tmp_renstra").val(),
            "id_unit":$("#id_unit").val(), "id_daerah":$("#id_daerah").val(),"kategori_unit":$("#kategori_unit").val(),
            "with_parent":1,"with_periode":1,"with_ik":1,'with_semester':1,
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
                $(".lbl-bulans").show();
                $(".lbl-bulan").html("");
                t += '<th colspan="13">Kinerja ' + tahun + '</th></tr>' +
                    '<tr><th>Target</th>';
                for (var j = 1; j < 13; j++) {
                    t += '<th align="center">Bln ' + j + '</th>';
                }
                ;
            }else{
                $(".lbl-bulans").hide();
                $(".lbl-bulan").html(cbulan);
                t += '<th colspan="5">Kinerja ' + tahun + ' Bulan '+cbulan+'</th></tr>' +
                    '<tr><th>Target</th>';
                t += '<th align="center">Realisasi </th>';
                t += '<th align="center">Faktor Penghambat</th>';
                t += '<th align="center">Faktor Pendorong</th>';
                t += '<th align="center">Catatan Kepala Daerah</th>';
            }

            t +='</tr></thead><tbody>';
            var n = 0;
            if(data.length > 0) {
                $.each(data, function (key, value) {
                    if (value.id_parent == 0) {
                        t += recursivedata(value.id_detail_renstra, value.urut, data,tahun,semester,cbulan);
                    }
                });
            }

            t += '</tbody></table>';
            $('#table'+tahun).html(t);
            if (dTable[tahun]== null) {
                dTable[tahun].draw();
                return;
            }

            $(".btn-add").prop('disabled',true);
            $(".btn-edit").prop('disabled',true);
            $(".btn-edit-visi").prop('disabled',true);
            $(".btn-delete").prop('disabled',true);
            $(".btn-add-indikator").prop('disabled',true);
            $(".btn-edit-indikator").prop('disabled',true);

            if($("#idtmpprogress").val()==1){
                $(".btn-add").prop('disabled',false);
                $(".btn-edit").prop('disabled',false);
                $(".btn-edit-visi").prop('disabled',false);
                $(".btn-delete").prop('disabled',false);
                $(".btn-add-indikator").prop('disabled',false);
                $(".btn-edit-indikator").prop('disabled',false);
            }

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

                $('#modalFormRenstra .lbl-kode_urut').html($(this).data('kode_urut'));
                $('#modalFormRenstra [name="kode_urut"]').val($(this).data('kode_urut'));
                $('#modalFormRenstra [name="urut"]').val($(this).data('urut'));
                $('#modalFormRenstra [name="tahun"]').val($(this).data('tahun'));
                $('#modalFormRenstra .lbl-judul').html('Edit Realisasi '+ obj.kategori);
                $('#modalFormRenstra .lbl-tahun').html($(this).data('tahun'));

                $("#modalFormRenstra").modal("show");
            });
        });

    }

    var param = {
        kategori :'VS',
        id_unit:$("#id_pemda").val(),
        id_daerah:$("#id_daerah").val()
    }

    renstraaktif(param);
    $("#id_unit").change();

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
