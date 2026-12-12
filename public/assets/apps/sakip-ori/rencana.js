$(document).ready(function () {
    $('.summernote').summernote({
        dialogsInBody: true,
        height: 100
    });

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
    $('#modalFormRenstra').on('hidden.bs.modal', function (e) {
        $("#modalFormRenstra form")[0].reset();
        $("#modalFormRenstra form [name='id_detail_renstra']").val("");
        $('#modalFormRenstra form [name="id_unit"]').val($("#id_unit").val());
        $('#modalFormRenstra form [name="id_daerah"]').val($("#id_daerah").val());
        $('#modalFormRenstra form [name="kategori"]').val($("#kategori").val());
        $("#modalFormRenstra form [name='id_unit_pj[]']").val("");
        $("#modalFormRenstra form [name='penanggung_jawab[]']").val("");
        $("#modalFormRenstra #kode_unsur").empty().change();
        $("#modalFormRenstra #id_unit_pj").empty().change();
        // $("#modalFormRenstra #penanggung_jawab").select2('destroy');
        $("#modalFormRenstra #penanggung_jawab").empty().change();
    });
    $('#modalFormRenstraKinerja').on('hidden.bs.modal', function (e) {
        $("#modalFormRenstraKinerja form")[0].reset();
        $("#modalFormRenstraKinerja .kinerja_renstra").val("");
        $("#modalFormRenstraKinerja .target_renstra").val("");
        $('#modalFormRenstraKinerja form [name="id_unit"]').val($("#id_unit").val());
        $('#modalFormRenstraKinerja form [name="id_daerah"]').val($("#id_daerah").val());
        $('#modalFormRenstraKinerja form [name="kategori"]').val($("#kategori_indikator").val());
        $("#modalFormRenstraKinerja form [name='id_parent']").val("");
        $("#modalFormRenstraKinerja form [name='id_ik']").val("");
        $("#modalFormRenstraKinerja form [name='id_unit_pj[]']").val("");
        $("#modalFormRenstraKinerja form [name='penanggung_jawab[]']").val("");
        $("#modalFormRenstraKinerja form [name='id_detail_renstra']").val("");
        $("#modalFormRenstraKinerja form [name='id_kinerja_renstra']").val("");
        //$("#modalFormRenstraKinerja #id_unit_pj_ik").select2('destroy');
        $("#modalFormRenstraKinerja #id_unit_pj_ik").empty().change();

        // $("#modalFormRenstraKinerja #penanggung_jawab_ik").select2('destroy');
        $("#modalFormRenstraKinerja #penanggung_jawab_ik").empty().change();
        $("#modalFormRenstraKinerja #id_ik").empty().change();
        $('.summernote[name="cara_pengukuran"]').summernote('code', '');
    });
    $("#btn-tambah").click(function () {
        $("#modalFormRenstra").modal("show");
    });

    $('#modalFormRenstra form').submit(function (e) {
        e.preventDefault();
        $("body").loading('start');
        var formData = new FormData($('#modalFormRenstra form')[0]);
        $("#modalFormRenstra button").prop("disabled", true);
        $.ajax({
            url: base_url + "/sakip/rencana/save",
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
                $("#modalFormRenstra").modal("hide");
                tabsakip();
            },
            complete: function () {
                $("#modalFormRenstra button").prop("disabled", false);
            }
        })
    });
    $('#modalFormRenstraKinerja form').submit(function (e) {
        e.preventDefault();
        $("body").loading('start');
        var formData = new FormData($('#modalFormRenstraKinerja form')[0]);
        $("#modalFormRenstraKinerja button").prop("disabled", true);
        $.ajax({
            url: base_url + "/sakip/rencana/saveindikator",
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
                $("#modalFormRenstraKinerja").modal("hide");
                tabsakip();
            },
            complete: function () {
                $("#modalFormRenstraKinerja button").prop("disabled", false);
            }
        })
    });

    $("#kode_unsur").change(function() {
        if($(this).val()!='') {
            $("#modalFormRenstra [name='kode_unsur'] :selected").each(function () {
                console.log($(this).text());
                $("#modalFormRenstra [name='uraian']").val($(this).text());
            });
        }
    });

    formrenstra =  function(obj,k,act=''){
        console.log(k + ' '+$("#id_unit").val());
        if($("#id_unit").val()==null) $("#id_unit").val($("#id_tmp_unit").val());
        $("#modalFormRenstra .uraian").show();
        $("#modalFormRenstra .kode_unsur").hide();
        $("#modalFormRenstra #id_unit_pj").empty().change();
        $("#modalFormRenstra #penanggung_jawab").empty().change();
        $("#modalFormRenstra #kode_unsur").empty().change();
        $("#modalFormRenstra [name='id_unit']").val($("#id_unit").val());

        if($("#kategori_unit").val()=='pemda'){
            $("#modalFormRenstra .opd").hide();
            $("#modalFormRenstra .targetpd").hide();
            if(k=='SS') {
                $("#modalFormRenstra .targetpd").show();
                $("#modalFormRenstra .pemda").hide();
                $('#modalFormRenstra [name="kategori_pj"]').val("TJ");
                $('#modalFormRenstra [name="kategori_parent_pj"]').val("MS");
            }else if(k=='IK') {
                $("#modalFormRenstra .targetpd").show();
                $("#modalFormRenstra .pemda").show();
                $('#modalFormRenstra [name="kategori_pj"]').val("IT");
                $('#modalFormRenstra [name="kategori_parent_pj"]').val("TJ");

            }else $("#modalFormRenstra .pemda").hide();
        }else {
            $("#modalFormRenstra .opd").show();
            $("#modalFormRenstra .pemda").hide();
            $("#modalFormRenstra .uraian").show();
            $("#modalFormRenstra .kode_unsur").hide();
            if(k=='TJ' || k=='IT' || k=='SS' || k=='IK')  {
                $("#modalFormRenstra .targetpd").show();
            }else{
                if(act=='add') var idrenstra = obj.id_renstra;
                else var idrenstra='';

                if(k=='PR') {
                    var p = {
                        'tag': k,
                        'id_unit': $("#id_unit").val(),
                        'id_parent': '',
                        'id_renstra':idrenstra,
                        'kode_unsur': ''
                    }
                }else{
                    var p = {
                        'tag': k,
                        'id_unit': $("#id_unit").val(),
                        'id_parent': obj.kode_unsur,
                        'id_renstra':idrenstra,
                        'kode_unsur': ''
                    }
                }
                initSelect2UnsurUnit($("#kode_unsur"),p,$("#modalFormRenstra"));
                $("#modalFormRenstra .kode_unsur").show();
                $("#modalFormRenstra .uraian").hide();

                $("#modalFormRenstra .targetpd").hide();
            }
        }

        for (var key in obj) {
            try {
                $('#modalFormRenstra .lbl-'+key).html(obj[key]);
                $('#modalFormRenstra [name="'+key+'"]').val(obj[key]);
                if($("#kategori_unit").val()=='pemda') {
                    if (k == 'SS' && act == 'add') {
                        $('#modalFormRenstra [name="id_gp"]').val(obj.id_parent);
                        $('#modalFormRenstra [name="id_gpp"]').val(obj.id_gp);
                    }

                    if (k == 'SS' && act == 'edit') {
                        $('#modalFormRenstra [name="id_gp"]').val(obj.id_gpf);
                        $('#modalFormRenstra [name="id_gpp"]').val(obj.id_gpp);
                    }
                }
            } catch (err) {
            }
        }



        if(obj.periode_status) {
            var periode_status_list = obj.periode_status.split(",");

            periode_status_list.forEach(function (item) {
                var status = item.split("|");
                $("[name='is_aktif_periode[" + status[0] + "]']").prop("checked", status[1] == '1');
            });
        }

        if(obj.unit_pj) {
            var unit_list = obj.unit_pj.split("----");

            unit_list.forEach(function (item) {
                var status = item.split("#");
                var option = new Option(status[1], item, true, true);
                $("#id_unit_pj").append(option).trigger('change');
            });
        }

        if(obj.kode_unsur && k==obj.kategori) {
            var option = new Option(obj.unsur, obj.kode_unsur, true, true);
            $("#kode_unsur").append(option).trigger('change');
        }

        if(obj.pegawai_pj) {
            var pegawai_list = obj.pegawai_pj.split(",");

            pegawai_list.forEach(function (item) {
                var status = item.split("#");
                var option = new Option(status[1], item, true, true);
                $("#penanggung_jawab").append(option).trigger('change');
            });
        }

    }

    formindikator =  function(obj,k,act=''){
        if($("#id_unit").val()==null) $("#id_unit").val($("#id_tmp_unit").val());
        $("#modalFormRenstraKinerja [name='id_unit']").val($("#id_unit").val());
        $("#modalFormRenstraKinerja .kinerja_renstra").val("");
        $("#modalFormRenstraKinerja .target_renstra").val("");
        $("#modalFormRenstraKinerja [name='id_unit']").val($("#id_unit").val());
        $("#modalFormRenstraKinerja #id_unit_pj_ik").empty().change();
        $("#modalFormRenstraKinerja #penanggung_jawab_ik").empty().change();
        $("#modalFormRenstraKinerja .targetpd").hide();
        if($("#kategori_unit").val()=='pemda'){
            $("#modalFormRenstraKinerja .targetpd").hide();
            $("#modalFormRenstraKinerja .opd").hide();
            $("#modalFormRenstraKinerja .sasaran").hide();
            if(k=='IT' || k=='IK')  $("#modalFormRenstraKinerja .targetpd").show();
            if(k=='SS') {
                $("#modalFormRenstraKinerja .targetpd").show();
                $("#modalFormRenstraKinerja .pemda").show();
                $('#modalFormRenstraKinerja [name="kategori_pj"]').val("TJ");
                $('#modalFormRenstraKinerja [name="kategori_parent_pj"]').val("MS");
            }else if(k=='TJ') {
                $("#modalFormRenstraKinerja .targetpd").show();
                $("#modalFormRenstraKinerja .pemda").hide();
            }else if(k=='IK') {
                $("#modalFormRenstraKinerja .sasaran").show();
                if(act=='add'){
                    var p ={
                        kategori: 'IT',
                        id_unit:$("#id_unit").val(),
                        id_daerah:$("#id_daerah").val(),
                        id_parent:obj.id_parent,
                        with_parent:1,
                        id_renstra:$('#id_tmp').val()
                    }
                }else{
                    var p ={
                        kategori: 'IT',
                        id_unit:$("#id_unit").val(),
                        id_daerah:$("#id_daerah").val(),
                        id_parent:obj.id_gp,
                        with_parent:1,
                        id_renstra:$('#id_tmp').val()
                    }
                }
                initSelect2Renstra($('#modalFormRenstraKinerja form [name="id_ik"]'),p,$("#modalFormRenstraKinerja"));

                $("#modalFormRenstraKinerja .pemda").show();
                $("#modalFormRenstraKinerja .targetpd").show();
                $('#modalFormRenstraKinerja [name="kategori_pj"]').val("IT");
                $('#modalFormRenstraKinerja [name="kategori_parent_pj"]').val("TJ");
            }else $("#modalFormRenstraKinerja .pemda").hide();
        }else {
            $("#modalFormRenstraKinerja .targetpd").hide();
            $("#modalFormRenstraKinerja .opd").show();
            $("#modalFormRenstraKinerja .pemda").hide();
            if(k=='TJ' || k=='IT' || k=='SS' || k=='IK')  $("#modalFormRenstraKinerja .targetpd").show();
        }

        for (var key in obj) {
            try {
                $('#modalFormRenstraKinerja .lbl-'+key).html(obj[key]);
                $('#modalFormRenstraKinerja [name="'+key+'"]').val(obj[key]);
                if($("#kategori_unit").val()=='pemda') {

                    if (k == 'IK' && act == 'add') {
                        $('#modalFormRenstraKinerja [name="id_gp"]').val(obj.id_detail_renstra);
                        $('#modalFormRenstraKinerja [name="id_gpp"]').val(obj.id_gp);
                    }
                    if (k == 'IK' && act == 'edit') {
                        $('#modalFormRenstraKinerja [name="id_gp"]').val(obj.id_ik_parent);
                        $('#modalFormRenstraKinerja [name="id_gpp"]').val(obj.id_gpp);
                    }
                }
            } catch (err) {
            }
        }
        $("#modalFormRenstraKinerja [name='id_unit']").val($("#id_unit").val());

        if(obj.kinerja && act!='add') {
            obj.kinerja.forEach(function (item) {
                $('#modalFormRenstraKinerja form [name="id_kinerja_renstra[' + item.tahun + ']"]').val(item.id_kinerja_renstra);
                $('#modalFormRenstraKinerja form [name="target[' + item.tahun + ']"]').val(parseFloat(item.target_renstra).toFixed(2));
            });
        }else{
            obj.kinerja.forEach(function (item) {
                $('#modalFormRenstraKinerja form [name="id_kinerja_renstra[' + item.tahun + ']"]').val("");
                $('#modalFormRenstraKinerja form [name="target[' + item.tahun + ']"]').val(0);
            });
        }

        if(obj.anggaran) {
            obj.anggaran.forEach(function (item) {
                $('#modalFormRenstraKinerja form [name="id_anggaran_renstra[' + item.tahun + ']"]').val(item.id_anggaran_renstra);
                $('#modalFormRenstraKinerja form [name="anggaran[' + item.tahun + ']"]').val(parseFloat(item.target_renstra).toFixed(2));
                $('#modalFormRenstraKinerja form [name="sumber_dana[' + item.tahun + ']"]').val(item.sumber_dana);
            });
        }

        disableTargetKinerja(obj);

        $("#modalFormRenstraKinerja form input[name^='anggaran']").maskMoney('mask');

        if(obj.periode_status) {
            var periode_status_list = obj.periode_status.split(",");

            periode_status_list.forEach(function (item) {
                var status = item.split("|");
                $("[name='is_aktif_periode[" + status[0] + "]']").prop("checked", status[1] == '1');
            });
        }

        if(obj.unit_pj) {
            var unit_list = obj.unit_pj.split("----");

            unit_list.forEach(function (item) {
                var status = item.split("#");
                var option = new Option(status[1], item, true, true);
                $("#id_unit_pj_ik").append(option).trigger('change');
            });
        }

        if(obj.pegawai_pj) {
            var pegawai_list = obj.pegawai_pj.split("----");

            pegawai_list.forEach(function (item) {
                var status = item.split("#");
                var option = new Option(status[1], item, true, true);
                $("#penanggung_jawab_ik").append(option).trigger('change');
            });
        }

    }

    recursivedata = function(id_parent, urut, data,misi){
        var t= '';
        var i=0, n=0,x=0;
        var kode_urut ='';
        $.each(data, function (key, value) {
            x++;
            if(id_parent == value.id_parent) {

                var kategori = value.tag;
                var btnact = '', btnik = '', btnadd = '', infrpjmd = '';
                var d = JSON.stringify(value).replace(/'/g, "\`");
                var h = "<input type='hidden' value='" + d + "'/>";

                var unitpj = "";
                if (value.id_rpjmd) infrpjmd += '<span class="badge badge-default">RPJMD</span>';
                if (value.unit_pj) {
                    var unit_list = value.unit_pj.split("----");
                    var separator = ', ';
                    var j = 0;
                    unit_list.forEach(function (item) {
                        j++;
                        var unit = item.split("#");
                        unitpj += unit[1];
                        if (j < unit_list.length) unitpj += separator;
                    });
                }
                var target_anggaran = '-', realisasi_anggaran = '-', target_renstra = '-', realisasi_renstra = '-';
                if (value.anggaran) {
                    value.anggaran.forEach(function (item) {
                        if (item.tahun == $("#tahun").val()) {
                            target_anggaran = formatCurrency(item.target_renstra);
                            realisasi_anggaran = (item.realisasi_renstra == null ? '-' : formatCurrency(item.realisasi_renstra));
                        }
                    });
                }

                if (value.kinerja) {
                    value.kinerja.forEach(function (item) {
                        if (item.tahun == $("#tahun").val()) {
                            target_renstra = (item.target_renstra == null ? '-' : parseFloat(item.target_renstra).toFixed(2));
                            realisasi_renstra = (item.realisasi_renstra == null ? '-' : parseFloat(item.realisasi_renstra).toFixed(2));
                        }
                    });
                }


                if (value.is_indikator == 1) {
                    n++;
                    var icon = '';
                    var urut_ik = '';
                    /*if (value.urut_ik) urut_ik = value.urut_ik;
                    else urut_ik = (value.kode_urut_kategori ? value.kode_urut_kategori : "");*/
                    urut_ik = (value.kode_urut_kategori ? value.kode_urut_kategori : "");
                    kode_urut = '<b><span class="text-black"> ' + urut + '#' + urut_ik + '.' + n + '</span></b>';
                    // btnadd += " <button class='btn btn-icon btn-primary btn-add' data-id_parent='"+value.id_parent+"' data-id_ik='"+value.id_detail_renstra+"' data-kategori='"+kategori['kategori_sub']+"' data-kategori_parent='"+kategori['kategori']+"' data-kategori_ik='"+kategori['kategori_indikator']+"' data-toggle='tooltip' title='Tambah "+kategori['lskategori']+"'><i class='fa fa-plus'></i> "+kategori['lskategori']+"</button>";

                    //btnik += '<span class="text-primary"><i class="fa fa-check"></i></span> '
                    var kurut = urut + '#' + urut_ik;
                    if (value.id_rpjmd) {
                        var uraian = value.uraian;
                    } else {
                        btnact += "<button class='btn btn-icon btn-default text-black btn-edit-indikator' data-kode_urut='" + kurut + "' data-id='" + value.id_detail_renstra + "' data-urut='" + n + "' data-kategori='" + value.kategori + "' data-id_parent='" + value.id_parent + "' data-toggle='tooltip' title='Edit Indikator'><i class='fa fa-edit'></i></button>" +
                            " <button class='btn btn-icon btn-default text-black btn-delete' data-id='" + value.id_detail_renstra + "' data-toggle='tooltip' title='Delete Indikator'><i class='fa fa-trash'></i></button>"
                        var uraian = ' <a href="#" class=\'btn-edit-indikator text-black\' data-kode_urut="' + kurut + '" data-id="' + value.id_detail_renstra + '" data-urut="' + n + '"  data-kategori="' + value.kategori + '" data-id_parent="' + value.id_parent + '"><span style="border-bottom:dashed 1px #999999">' + value.uraian + '</span></a>';
                    }
                } else {
                    i++;
                    target_renstra = '-';
                    realisasi_renstra = '-';
                    kode_urut = urut + '.' + value.urut;
                    if (kategori.kategori_indikator) {
                        var icon = '<i class="fa fa-level-down"></i> ';
                        if(kategori['kategori_indikator']=='IT') kurut = kode_urut+'#';
                        if(kategori['kategori_indikator']=='IK') kurut = kode_urut+'#0';
                        if(kategori['kategori_indikator']=='IP') kurut = kode_urut+'#0.0';
                        if(kategori['kategori_indikator']=='IG') kurut = kode_urut+'#0.0.0';
                        if(kategori['kategori_indikator']=='IS') kurut = kode_urut+'#0.0.0.0';

                        if (kategori.kategori_unit == 'pemda' && kategori.kategori_sub == 'PR') btnadd += ' ';
                        else if (value.kategori != 'SK') btnadd += " <button class='btn btn-icon btn-primary btn-add' data-kode_urut='" + kode_urut + "' data-id_parent='" + value.id_detail_renstra + "' data-kategori='" + kategori['kategori_sub'] + "' data-kategori_parent='" + kategori['kategori'] + "' data-kategori_ik='" + kategori['kategori_indikator'] + "' data-toggle='tooltip' title='Tambah " + kategori['lskategori'] + "'><i class='fa fa-plus'></i> " + kategori['lskategori'] + "</button>";

                        btnik += " <button class='btn btn-icon btn-default text-danger btn-add-indikator' data-kode_urut='" + kurut + "' data-id_parent='" + value.id_detail_renstra + "' data-kategori='" + kategori['kategori_indikator'] + "' data-toggle='tooltip' title='Tambah Indikator " + kategori['lkategori'] + "'><i class='fa fa-info-circle'></i> " + kategori['lkategori'] + "</button><br><small><i>*Tambah indikator</i></small>";
                    } else {
                        var icon = '';
                        btnik += ' ';
                        if ($("#kategori_unit").val() == 'pemda') btnadd += " <button class='btn btn-icon btn-primary btn-add' data-kode_urut='" + kode_urut + "' data-id_parent='" + value.id_detail_renstra + "' data-kategori='" + kategori['kategori_sub'] + "' data-kategori_parent='" + kategori['kategori'] + "' data-kategori_ik='" + kategori['kategori_indikator'] + "' data-toggle='tooltip' title='Tambah " + kategori['lskategori'] + "'><i class='fa fa-plus'></i> " + kategori['lskategori'] + "</button>";
                        else {
                            if (misi.includes(value.id_detail_renstra) && value.kategori == 'MS') btnadd += " <button class='btn btn-icon btn-primary btn-add' data-kode_urut='" + kode_urut + "' data-id_parent='" + value.id_detail_renstra + "' data-kategori='" + kategori['kategori_sub'] + "' data-kategori_parent='" + kategori['kategori'] + "' data-kategori_ik='" + kategori['kategori_indikator'] + "' data-toggle='tooltip' title='Tambah " + kategori['lskategori'] + "'><i class='fa fa-plus'></i> " + kategori['lskategori'] + "</button>";
                            else if (value.kategori != 'MS') btnadd += " <button class='btn btn-icon btn-primary btn-add' data-kode_urut='" + kode_urut + "' data-id_parent='" + value.id_detail_renstra + "' data-kategori='" + kategori['kategori_sub'] + "' data-kategori_parent='" + kategori['kategori'] + "' data-kategori_ik='" + kategori['kategori_indikator'] + "' data-toggle='tooltip' title='Tambah " + kategori['lskategori'] + "'><i class='fa fa-plus'></i> " + kategori['lskategori'] + "</button>";
                        }
                    }

                    if (value.id_unit == $("#id_unit").val()) {
                        if (value.id_rpjmd) {
                            var uraian = ' <a href="#" class=\'btn-edit text-black\' data-kode_urut="' + urut + '" data-id="' + value.id_detail_renstra + '" data-urut="' + i + '"  data-kategori="' + value.kategori + '" data-id_parent="' + value.id_parent + '"><span style="border-bottom:dashed 1px #999999">' + value.uraian + '</span></a>';
                            btnact += "<button class='btn btn-icon btn-default btn-edit text-black' data-kode_urut='" + urut + "' data-id='" + value.id_detail_renstra + "' data-urut='" + i + "'  data-kategori='" + value.kategori + "' data-id_parent='" + value.id_parent + "' data-toggle='tooltip' title='Edit " + kategori['lkategori'] + "'><i class='fa fa-edit'></i></button>";
                        } else {
                            var uraian = ' <a href="#" class=\'btn-edit text-black\' data-kode_urut="' + urut + '" data-id="' + value.id_detail_renstra + '" data-urut="' + i + '"  data-kategori="' + value.kategori + '" data-id_parent="' + value.id_parent + '"><span style="border-bottom:dashed 1px #999999">' + value.uraian + '</span></a>';
                            btnact += "<button class='btn btn-icon btn-default btn-edit text-black' data-kode_urut='" + urut + "' data-id='" + value.id_detail_renstra + "' data-urut='" + i + "'  data-kategori='" + value.kategori + "' data-id_parent='" + value.id_parent + "' data-toggle='tooltip' title='Edit " + kategori['lkategori'] + "'><i class='fa fa-edit'></i></button>" +
                                " <button class='btn btn-icon btn-default btn-delete text-black' data-id='" + value.id_detail_renstra + "' data-toggle='tooltip' title='Delete " + kategori['lkategori'] + "'><i class='fa fa-trash'></i></button>"
                        }
                    } else var uraian = value.uraian;
                }
                if ((misi.includes(value.id_detail_renstra) && value.kategori == 'MS')|| value.kategori!='MS'){
                    t += '<tr style="background-color: ' + value.bg_color + '" class="text-black">' +
                        /* '<td style="display:none">&nbsp;</td> ' +*/
                        '<td align="left">' + btnact + '</td>' +
                        '<td>' + kode_urut + '. </td>' +
                        '<td><span class="text-xs text-primary text-bold"><i>' + value.uraian_kategori + '.</i></span>' +
                        '</br>' + uraian + ' ' + infrpjmd + '</td>' +
                        '<td align="center">' + btnik + '</td>' +
                        '<td>' + h + btnadd + '</td>' +

                        /* '<td><span class="text-xs text-primary text-bold"><i>'+value.uraian_kategori+'.</i></span> '  + value.uraian + '<br><span class="text-xs text-primary"><i>'+value.uraian_kategori_parent+'.</i> '+value.uraian_parent+'</span></td>' +*/
                        '<td align="center">' + target_renstra + '</td>' +
                        /*'<td>'+realisasi_renstra+'</td>' +*/
                        '<td align="right">' + target_anggaran + '</td>' +
                        /*'<td>'+realisasi_anggaran+'</td>' +*/
                        '<td>' + unitpj + '</td></tr>';
                }
                t += recursivedata(value.id_detail_renstra, kode_urut, data, misi);

            }
        });
        return t;
    }

    tabsakip = function () {
        console.log($("#id_renstra").val());
        $("body").loading('start');
        if($("#kategori_unit").val()=='pemda') $(".opd").hide();
        else $(".opd").show();

        $('#div-sakip').html("");
        if ($.fn.DataTable.isDataTable("table.display")) $("table.display").DataTable().destroy();
        var url = base_url + "/sakip/rencana/grid";
        var param = {
            "id_renstra":$("#id_tmp_renstra").val(),
            "id_unit":$("#id_unit").val(), "id_daerah":$("#id_daerah").val(),"kategori_unit":$("#kategori_unit").val(),
            "with_parent":1,"with_periode":1,"with_ik":1,
            'tahun':$("#tahun").val(),'id_pemda':$("#id_pemda").val()
        };

        var req = $.post(url, param).done(function (data) {
            $("body").loading('stop');
            var t = '<table class="table table-condensed table-responsive" id="tb-sakip" width="100%">' +
                '<thead><tr><th rowspan="2" width="14%">&nbsp; </th>' +
                '<th rowspan="2">Kode</th>' +
                '<th rowspan="2">Uraian</th><th rowspan="2">&nbsp;</th><th rowspan="2">&nbsp;</th>' +
                '<th colspan="2">Target '+$("#tahun").val() +'</th><th rowspan="2">Pengampu</th>';
            t += '</tr><tr><th>Kinerja</th><th>Anggaran</th></tr></thead><tbody>';
            var n = 0,flag=[],misi=[];
            if(data.length > 0) {
                for(var i = 0; i < data.length; i++){
                    if($("#kategori_unit").val()=='pemda' && data[i].kategori == 'MS'){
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
                console.log(misi);
                $.each(data, function (key, value) {
                    if (value.id_parent == 0) {
                        n++;
                        var d = JSON.stringify(value).replace(/'/g, "\`");
                        var h = "<input type='hidden' value='" + d + "'/>";
                        var btnadd = '',btnact='';
                        var target_anggaran='-', realisasi_anggaran='-',target_renstra='-',realisasi_renstra='-';

                        if(value.id_unit==$("#id_unit").val())  {
                            btnact += "<button class='btn btn-icon btn-default btn-edit-visi text-black' data-toggle='tooltip' title='Edit Visi'><i class='fa fa-edit'></i></button>";
                            btnadd += "<button class='btn btn-icon btn-primary btn-add' data-kode_urut='" + value.urut + "' data-kategori='" + value.tag['kategori_sub'] + "' data-id_parent='" + value.id_detail_renstra + "' data-toggle='tooltip' title='Tambah Misi'><i class='fa fa-plus'></i> Misi</button>";
                        }
                        if (value.kinerja) {
                            target_renstra='-';realisasi_renstra='-';
                            value.kinerja.forEach(function (item) {
                                if (item.tahun == $("#tahun").val()) {
                                    target_renstra = (item.target_renstra == null ? '-' : parseFloat(item.target_renstra).toFixed(2));
                                    realisasi_renstra = (item.realisasi_renstra == null ? '-' : parseFloat(item.realisasi_renstra).toFixed(2));
                                }
                            });
                        }

                        t += '<tr style="background-color: '+value.bg_color+'" class="text-black">' +
                            /*'<td style="display:none"></td>' +*/
                            '<td align="left">' + btnact + '</td>' +
                            '<td>' + value.urut + '.</td>' +
                            '<td><span class="text-xs text-primary text-bold"><i>' + value.uraian_kategori + '</i>.</span> ' + value.uraian + ' </td>' +
                            '<td>&nbsp;</td>' +
                            '<td>' + h +btnadd + '</td>' +
                            '<td align="center">-</td>' +
                            '<td align="right">-</td><td></td></tr>';
                        t += recursivedata(value.id_detail_renstra, value.urut, data,misi);
                    }
                });
            }

            t += '</tbody></table>';
            $('#div-sakip').html(t);
            if($("#kategori_unit").val()=='pemda' && data.length < 1) {
                var oTable = $('#tb-sakip').DataTable({
                    dom: 'Bfl<"header">rtip',
                    responsive: true,
                    pageLength: 50,
                    "order": [],
                    "columnDefs": [ {
                        "targets"  : 'no-sort',
                        "orderable": false,
                    }],
                    /*order: [[1, 'desc']],
                     rowGroup: {
                         dataSrc: [1]
                     },
                     columnDefs: [{
                         targets: [1],
                         visible: false
                     }],*/
                    buttons: [
                        {
                            text: '<i class="fa fa-plus"></i> Visi',
                            action: function (e, dt, node, config) {
                                $('#modalFormVisi .periode_renstra').prop('readonly',false);
                                $('#modalFormVisi [name="id_renstra"]').val("");
                                $("#modalFormVisi").modal("show");
                            }
                        }],
                    "footerCallback": function (row, data, start, end, display) {
                    }
                });
            }else{
                var oTable = $('#tb-sakip').DataTable({
                    dom: 'fl<"header">rtip',
                    responsive: true,
                    pageLength: 50,
                    "order": [],
                    "columnDefs": [ {
                        "targets"  : 'no-sort',
                        "orderable": false,
                    }],
                    /*buttons: ['print', 'excelHtml5', 'pdfHtml5'],*/
                    "footerCallback": function (row, data, start, end, display) {
                    }
                });
            }

            $(document).on('click', '#tb-sakip .btn-add', function () {
                var tr = $(this).parents("tr").hasClass("child") ? $(this).parents("tr").prev(): $(this).parents("tr");
                //var aData = oTable.row(tr).data();
                var d = $(this).closest('tr').find('input[type="hidden"]').val();
                var obj = JSON.parse(d);

                formrenstra(obj,$(this).data('kategori'),'add');
                var p = {
                    'id_parent': obj.id_detail_renstra,
                    'id_unit':$("#id_unit").val(),
                    'kategori':$(this).data('kategori')
                }
                nourut($('#modalFormRenstra [name="urut"]'),p);
                $('#modalFormRenstra [name="id_detail_renstra"]').val("");
                $('#modalFormRenstra [name="uraian"]').val("");
                $('#modalFormRenstra [name="id_unit"]').val($("#id_unit").val());
                $('#modalFormRenstra [name="id_parent"]').val($(this).data('id_parent'));
                $('#modalFormRenstra [name="kategori"]').val($(this).data('kategori'));
                $('#modalFormRenstra [name="kode_urut"]').val($(this).data('kode_urut'));
                $('#modalFormRenstra .lbl-kode_urut').html($(this).data('kode_urut'));
                $('#modalFormRenstra .lbl-lkategori').html('<b>'+obj.tag['lkategori']+': </b>');
                $('#modalFormRenstra .lbl-lpkategori').html(obj.tag['lpkategori']);
                $('#modalFormRenstra .lbl-lskategori').html(obj.tag['lskategori']);
                $('#modalFormRenstra .lbl-judul').html('Tambah '+ obj.tag['lskategori']);


                $("#modalFormRenstra").modal("show");

            });

            $(document).on('click', '#tb-sakip .btn-edit', function () {
                var tr = $(this).parents("tr").hasClass("child") ? $(this).parents("tr").prev(): $(this).parents("tr");
                //var aData = oTable.row(tr).data();
                var d = $(this).closest('tr').find('input[type="hidden"]').val();
                var obj = JSON.parse(d);

                formrenstra(obj,$(this).data('kategori'),'edit');

                $('#modalFormRenstra .lbl-kode_urut').html($(this).data('kode_urut'));
                $('#modalFormRenstra .lbl-lkategori').html('<b>'+obj.tag['lpkategori']+': </b>');
                $('#modalFormRenstra .lbl-lpkategori').html(obj.tag['lpkategori']);
                $('#modalFormRenstra .lbl-lskategori').html(obj.tag['lkategori']);
                $('#modalFormRenstra .lbl-judul').html('Edit '+ obj.tag['lkategori']);
                $('#modalFormRenstra .lbl-uraian').html(obj.uraian_parent);
                $('#modalFormRenstra [name="urut"]').val($(this).data('urut'));
                $('#modalFormRenstra [name="kode_urut"]').val($(this).data('kode_urut'));

                $("#modalFormRenstra").modal("show");

            });

            $(document).on('click', '#tb-sakip .btn-edit-visi', function () {
                var tr = $(this).parents("tr").hasClass("child") ? $(this).parents("tr").prev(): $(this).parents("tr");
                // var aData = oTable.row(tr).data();
                var d = $(this).closest('tr').find('input[type="hidden"]').val();
                var obj = JSON.parse(d);

                for (var key in obj) {
                    try {
                        $('#modalFormVisi .lbl-'+key).html(obj[key]);
                        $('#modalFormVisi [name="'+key+'"]').val(obj[key]);
                    } catch (err) {
                    }
                }
                $('#modalFormVisi .periode_renstra').prop('readonly',true);
                $('.summernote[name="visi"]').summernote('code',obj.uraian);

                $("#modalFormVisi").modal("show");

            });

            $(document).on('click', '#tb-sakip .btn-add-indikator', function () {
                var tr = $(this).parents("tr").hasClass("child") ? $(this).parents("tr").prev(): $(this).parents("tr");
                //var aData = oTable.row(tr).data();
                var d = $(this).closest('tr').find('input[type="hidden"]').val();
                var obj = JSON.parse(d);

                formindikator(obj,$(this).data('kategori'),'add');
                var p = {
                    'id_parent': obj.id_detail_renstra,
                    'id_unit':$("#id_unit").val(),
                    'kategori':$(this).data('kategori')
                }
                nourut($('#modalFormRenstraKinerja [name="urut"]'),p);

                $('#modalFormRenstraKinerja [name="id_detail_renstra"]').val("");
                $('#modalFormRenstraKinerja [name="uraian"]').val("");
                $("#modalFormRenstraKinerja [name='id_unit']").val($("#id_unit").val());
                $('#modalFormRenstraKinerja [name="id_parent"]').val($(this).data('id_parent'));
                $('#modalFormRenstraKinerja [name="kategori"]').val($(this).data('kategori'));
                $('#modalFormRenstraKinerja [name="kode_urut"]').val($(this).data('kode_urut'));
                $('#modalFormRenstraKinerja .lbl-kode_urut').html($(this).data('kode_urut'));
                $('#modalFormRenstraKinerja .lbl-lkategori').html('<b>'+obj.tag['lkategori']+': </b>');
                $('#modalFormRenstraKinerja .lbl-lpkategori').html(obj.tag['lpkategori']);
                $('#modalFormRenstraKinerja .lbl-lskategori').html(obj.tag['lskategori']);
                $('#modalFormRenstraKinerja .lbl-judul').html('Tambah Indikator '+ obj.tag['lkategori']);


                $("#modalFormRenstraKinerja").modal("show");

            })

            $(document).on('click', '#tb-sakip .btn-edit-indikator', function () {
                var tr = $(this).parents("tr").hasClass("child") ? $(this).parents("tr").prev(): $(this).parents("tr");
                // var aData = oTable.row(tr).data();
                var d = $(this).closest('tr').find('input[type="hidden"]').val();
                var obj = JSON.parse(d);

                formindikator(obj,$(this).data('kategori'),'edit');

                $('#modalFormRenstraKinerja .lbl-kode_urut').html($(this).data('kode_urut'));
                $('#modalFormRenstraKinerja .lbl-lkategori').html('<b>'+obj.tag['lkategori']+': </b>');
                $('#modalFormRenstraKinerja .lbl-lpkategori').html(obj.tag['lpkategori']);
                $('#modalFormRenstraKinerja .lbl-lskategori').html(obj.tag['lskategori']);
                $('#modalFormRenstraKinerja .lbl-judul').html('Edit Indikator '+ obj.tag['lkategori']);
                $('#modalFormRenstraKinerja .lbl-uraian').html(obj.uraian_parent);
                $('#modalFormRenstraKinerja [name="urut"]').val($(this).data('urut'));
                $('#modalFormRenstraKinerja [name="kode_urut"]').val($(this).data('kode_urut'));

                $("#modalFormRenstraKinerja").modal("show");

            });

            $(document).on('click', '#tb-sakip .btn-delete', function () {
                var tr = $(this).parents("tr").hasClass("child") ? $(this).parents("tr").prev(): $(this).parents("tr");
                //var aData = oTable.row(tr).data();
                var d = $(this).closest('tr').find('input[type="hidden"]').val();
                var obj = JSON.parse(d);

                swal({
                    title: "Hapus Indikator",
                    text: "Anda yakin akan menghapus  - '"+obj.uraian+"'  ?",
                    type: "warning",
                    showDenyButton: true,
                    showCancelButton: true,
                    cancelButtonText: "Batal",
                    confirmButtonText: "Hapus",
                    closeOnConfirm: true,
                }).then(function (willSend) {
                    if (willSend) {
                        $.ajax({
                            url: base_url + "/sakip/rencana/deleterenstra",
                            type: "post",
                            data: $.param({id_detail_renstra: obj.id_detail_renstra}),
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
                                tabsakip();
                            }
                        })
                    }else{}
                });
            });

        })
            .always(function () {

            });
    }

    tabsakip();

    $('#demo-custom-toolbar').appendTo($("div.newtoolbar"));
    /* $('#tb-sakip').on( 'click', 'tr', function () {
         if ( $(this).hasClass('selected') ) {
             $(this).removeClass('selected');
         }
         else {
             oTable.$('tr.selected').removeClass('selected');
             $(this).addClass('selected');
         }
     } );
     */

    function disableTargetKinerja(data){
        if(data.periode_status) {
            var periode_status_list = data.periode_status.split(",");
            periode_status_list.forEach(function (item) {
                var status = item.split("|");
                $('#modalFormRenstraKinerja form [name="id_kinerja_renstra[' + status[0] + ']"]').prop("disabled", status[1] == '0');
                $('#modalFormRenstraKinerja form [name="target[' + status[0] + ']"]').prop("disabled", status[1] == '0');
                $('#modalFormRenstraKinerja form [name="id_anggaran_renstra[' + status[0] + ']"]').prop("disabled", status[1] == '0');
                $('#modalFormRenstraKinerja form [name="anggaran[' + status[0] + ']"]').prop("disabled", status[1] == '0');
                $('#modalFormRenstraKinerja form [name="sumber_dana[' + status[0] + ']"]').prop("disabled", status[1] == '0');
            });
        }
    }

    var param = {
        kategori :'VS',
        id_unit:$("#id_pemda").val(),
        id_daerah:$("#id_daerah").val()
    }

    renstraaktifrencana(param);
    $("#tahun").on('change',function(){
        $('[name="id_unit"]').val($("#id_unit").val());
        $('[name="id_daerah"]').val($("#id_daerah").val());
        var param = {
            kategori :'VS',
            id_unit:$("#id_pemda").val(),
            id_daerah:$("#id_daerah").val()
        }
        tabsakip();
    });

    $("#id_unit").on('change',function(){
        $('[name="id_unit"]').val($("#id_unit").val());
        $('[name="id_daerah"]').val($("#id_daerah").val());
        var param = {
            kategori :'VS',
            id_unit:$("#id_pemda").val(),
            id_daerah:$("#id_daerah").val()
        }
        //renstraaktifrencana(param);
        tabsakip();
    });
    $("#id_daerah").on('change',function(){
        $('[name="id_unit"]').val($("#id_unit").val());
        $('[name="id_daerah"]').val($("#id_daerah").val());
        var param = {
            kategori :'VS',
            id_unit:$("#id_pemda").val(),
            id_daerah:$("#id_daerah").val()
        }
        //renstraaktifrencana(param);
        tabsakip();
    });

    var pp ={
        kategori: $("#kategori").val(),
        id_unit:$("#id_unit").val(),
        id_daerah:$("#id_daerah").val(),
        id_renstra:$('#modalFormRenstra [name="id_renstra"]').val()
    }

    var p ={
        kategori: $("#kategori_indikator").val(),
        id_unit:$("#id_unit").val(),
        id_daerah:$("#id_daerah").val(),
        with_parent:1,
        id_renstra:$('#modalFormRenstra [name="id_renstra"]').val()
    }



    //initSelect2Renstra($('#modalFormRenstra form [name="id_parent"]'),pp,$("#modalFormRenstra"));
    //initSelect2Renstra($('#modalFormRenstraKinerja form [name="id_ik"]'),p,$("#modalFormRenstraKinerja"));
    initSelect2UnitTag($("#id_unit_pj"),'',$("#modalFormRenstra"),true);
    initSelect2PegawaiTag($("#penanggung_jawab"),'',$("#modalFormRenstra"));
    initSelect2UnitTag($("#id_unit_pj_ik"),'',$("#modalFormRenstraKinerja"),true);
    initSelect2PegawaiTag($("#penanggung_jawab_ik"),'',$("#modalFormRenstraKinerja"));

    $('#modalFormVisi').on('hidden.bs.modal', function (e) {
        $("#modalFormVisi form")[0].reset();
        $("#modalFormVisi form [name='id_renstra']").val("");
        $('#modalFormVisi form [name="id_unit"]').val($("#id_unit").val());
        $('[name="id_daerah"]').val($("#id_daerah").val());
        $('.summernote[name="visi"]').summernote('code', '');
        $("#modalFormVisi .modal-title").html("<h5 class='m-0'>Tambah Visi</h5>" +
            "<h4 class='m-0'>" + $("#unit").val() + "</h4>" );
    });
    $("#btn-tambah-visi").click(function () {
        $("#modalFormVisi").modal("show");
    });
    $('#modalFormVisi form').submit(function (e) {
        e.preventDefault();
        $("body").loading('start');
        var formData = new FormData($('#modalFormVisi form')[0]);
        $("#modalFormVisi button").prop("disabled", true);
        $.ajax({
            url: base_url + "/renstra/visi/save",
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

                $("#modalFormVisi").modal("hide");
                tabsakip();
            },
            complete: function () {
                $("#modalFormVisi button").prop("disabled", false);
            }
        })
    });
});