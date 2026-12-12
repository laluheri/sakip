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
    var bulanCurrent = $("#bulan_current").val()


    $('#modalFormRenstra').on('hidden.bs.modal', function (e) {
        $("#modalFormRenstra form")[0].reset();
        $("#modalFormRenstra [name='id_unit']").val($("#id_unit").val());
        $('#modalFormRenstra form [name="id_detail_renstra"]').val("");
        $('#modalFormRenstra form [name="id_kinerja_renstra"]').val("");
        $('#modalFormRenstra form [name="id_parent"]').val("");
        $('#modalFormRenstra form [name="id_semester"]').val("");
        $('#modalFormRenstra form [name="tahun"]').val("");
        $('#modalFormRenstra form [name="bulan"]').val("");
        $("#modalFormRenstra .modal-title").html("Tambah Sasaran");
    });

    var currentTahun = periodeCurrent;
    var currentSemester = semesterCurrent;
    var currentBulan = bulanCurrent;
    $(".nav-tabs-tahun li").click(function (){
        var tahun = $(this).data("tahun");
        var semester = $(".tab-pane-tahun[data-tahun='"+tahun+"']").find(".tab-pane-semester.active").data("semester");
        var bulan = $(".tab-pane-tahun[data-tahun='"+tahun+"']").find(".tab-pane-semester.active").data("bulan");
        currentTahun = tahun;
        currentSemester = semester;
        currentBulan = bulan;
        tabsakip(tahun, semester, bulan);
    });
    $(".nav-tabs-semester li").click(function (e){
        e.preventDefault();
        // $(this).tab('show');
        var semester = $(this).data("semester");
        var bulan = $(this).data("bulan");
        currentSemester = semester;
        currentBulan = bulan;
        tabsakip(currentTahun, semester, bulan);
    });

    $('#modalFormRenstra form').submit(function (e) {
        e.preventDefault();
        var formData = new FormData($('#modalFormRenstra form')[0]);
        $("#modalFormRenstra button").prop("disabled", true);
        $.ajax({
            url: base_url + "/sakip/capaian/savebulanan",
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
                tabsakip(currentTahun,currentSemester,currentBulan);
            },
            complete: function () {
                $("#modalFormRenstra button").prop("disabled", false);
            }
        })
    });

    var dTable = {};
    for(var i=periodeMulai; i<=periodeSelesai; i++){
        dTable[i] = {};
    }
    tabsakip(currentTahun, currentSemester, currentBulan);
    formindikator =  function(obj){
        if($("#id_unit").val()==null) $("#id_unit").val($("#id_tmp_unit").val());
        for (var key in obj) {
            try {
                $('#modalFormRenstra .lbl-'+key).html(obj[key]);
                $('#modalFormRenstra [name="'+key+'"]').val(obj[key]);
            } catch (err) {
            }
        }
        $("#modalFormRenstra [name='id_unit']").val($("#id_unit").val());

        if(obj.kinerja) {
            obj.kinerja.forEach(function (item) {
                if(item.target_renstra && item.target_renstra!=0) {
                    $('#modalFormRenstra form [name="target_renstra"]').prop('readonly',true);
                    $('#modalFormRenstra form [name="realisasi_renstra"]').prop('readonly',false);
                }
                else{
                    $('#modalFormRenstra form [name="target_renstra"]').prop('readonly',false);
                    $('#modalFormRenstra form [name="realisasi_renstra"]').prop('readonly',true);
                }
                $('#modalFormRenstra form [name="id_kinerja_renstra"]').val(item.id_kinerja_renstra);
                $('#modalFormRenstra form [name="target_renstra"]').val(item.target_renstra);
                $('#modalFormRenstra form [name="realisasi_renstra"]').val(item.realisasi_renstra);
            });
        }else{
            $('#modalFormRenstra form [name="target_renstra"]').prop('readonly',false);
            $('#modalFormRenstra form [name="realisasi_renstra"]').prop('readonly',true);
        }
    }

    recursivedata = function(id_parent, urut, data,tahun,semester,bulan){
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
                var target_anggaran='-', realisasi_anggaran='-',target_renstra='-',realisasi_renstra='-';
                if (value.is_indikator == 1) {
                    n++;
                    var urut_ik='';
                    /*if(value.urut_ik) urut_ik = value.urut_ik;
                    else urut_ik = (value.kode_urut_kategori?value.kode_urut_kategori:"");*/
                    urut_ik = (value.kode_urut_kategori ? value.kode_urut_kategori : "");
                    kode_urut = '<b><span class="text-black"> ' + urut + '#' + urut_ik + '.'+n+'</span></b>';
                    var kurut=urut + '#' + urut_ik;

                    if(value.kategori=='IG' || value.kategori=='IS') btnact += "<button class='btn btn-icon btn-default text-danger btn-edit' data-kode_urut='" + kurut + "' data-id='" + value.id_detail_renstra + "' data-urut='" + n + "' data-tahun='" + tahun + "'  data-bulan='"+bulan+"' data-id_semester='" + semester + "' data-toggle='tooltip' title='Edit Capaian'><i class='fa fa-edit'></i></button>";
                    var uraian = ' <a href="#" class=\'btn-edit text-black\' data-kode_urut="' + kurut + '" data-id="' + value.id_detail_renstra + '" data-urut="' + n + '"  data-tahun="' + tahun + '" data-bulan="'+bulan+'" data-id_semester="' + semester + '"><span style="border-bottom:dashed 1px #999999">' + value.uraian + '</span></a>';

                } else {
                    i++;
                    //kode_urut = urut + '.' + i;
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


                    if (value.kinerja) {
                        value.kinerja.forEach(function (item) {
                            if (item.tahun == tahun && item.bulan==bulan) {
                                target_renstra = (item.target_renstra == null ? '-' : parseFloat(item.target_renstra).toFixed(2));
                                realisasi_renstra = (item.realisasi_renstra == null ? '-' : parseFloat(item.realisasi_renstra).toFixed(2));
                            }
                        });
                    }
                    t += '<td align="center" class="' + bgcolor + '">' + target_renstra + '</td>' +
                        '<td align="center" class="' + bgcolor + ' text-bold">' + realisasi_renstra + '</td>';
                    t += '</tr>';
                }
                t += recursivedata(value.id_detail_renstra,kode_urut,data,tahun,semester,bulan);
            }
        });
        return t;
    }

    function tabsakip (tahun,semester,bulan) {
        $("body").loading('start');
        if($("#id_unit").val()){
            $("[name='id_unit']").val($("#id_unit").val());
        }
        $('#table'+tahun+semester+bulan).html("");
        if ($.fn.DataTable.isDataTable("table.display")) $("table.display").DataTable().destroy();
        var url = base_url + "/sakip/capaian/gridbulan";
        var param = {
            "id_renstra":$("#id_tmp_renstra").val(),
            "id_unit":$("#id_unit").val(), "id_daerah":$("#id_daerah").val(),"kategori_unit":$("#kategori_unit").val(),
            "with_parent":1,"with_periode":1,"with_ik":1,'id_semester':semester,
            'id_pemda':$("#id_pemda").val(), 'tahun':tahun, 'bulan':bulan
        };

        var req = $.post(url, param).done(function (data) {
            $("body").loading('stop');
            var t = '<table class="table table-condensed table-responsive" id="tableMisi'+tahun+semester+bulan+'" width="100%">' +
                '<thead><tr><th rowspan="2">Kode</th>' +
                '<th rowspan="2">Uraian</th>' +
                '<th rowspan="2">&nbsp;</th>';
            t += '<th colspan="3">Kinerja ' + tahun + ' Bulan '+bulan+'</th></tr><tr>';
            t += '<th>Target</th><th>Realisasi</th>';
            t +='</tr></thead><tbody>';
            var n = 0;
            if(data.length > 0) {
                $.each(data, function (key, value) {
                    if (value.id_parent == 0) {
                        t += recursivedata(value.id_detail_renstra, value.urut, data,tahun,semester,bulan);
                    }
                });
            }

            t += '</tbody></table>';
            $('#table'+tahun+""+semester+""+bulan).html(t);
            //dTable[tahun][semester] = $('#tableMisi'+tahun+semester).DataTable({


            $(".btn-add").prop('disabled',true);
            $(".btn-edit").prop('disabled',true);
            $(".btn-edit-visi").prop('disabled',true);
            $(".btn-delete").prop('disabled',true);
            $(".btn-add-indikator").prop('disabled',true);
            $(".btn-edit-indikator").prop('disabled',true);

            if($("#idtmpset").val()==1){
                $(".btn-add").prop('disabled',false);
                $(".btn-edit").prop('disabled',false);
                $(".btn-edit-visi").prop('disabled',false);
                $(".btn-delete").prop('disabled',false);
                $(".btn-add-indikator").prop('disabled',false);
                $(".btn-edit-indikator").prop('disabled',false);
            }

            $('#tableMisi'+tahun+semester+bulan).DataTable({
                dom: 'fl<"header">rtip',
                responsive: true,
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
                $('#modalFormRenstra [name="id_semester"]').val($(this).data('id_semester'));
                $('#modalFormRenstra .lbl-id_semester').html($(this).data('id_semester'));
                $('#modalFormRenstra [name="tahun"]').val($(this).data('tahun'));
                $('#modalFormRenstra [name="bulan"]').val($(this).data('bulan'));
                $('#modalFormRenstra .lbl-judul').html('Edit Capaian '+ obj.kategori);

                $("#modalFormRenstra").modal("show");
            });
            //enablerenstra();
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

        tabsakip(currentTahun, currentSemester,currentBulan);
        //dTable[currentTahun][currentSemester].ajax.reload();
    });
    $("#id_daerah").on('change',function(){
        tabsakip(currentTahun, currentSemester, currentBulan);
        //dTable[currentTahun][currentSemester].ajax.reload();
    })

});