$(document).ready(function () {
    $(".btn-add").prop('disabled', true);
    $(".btn-edit").prop('disabled', true);
    $(".btn-delete").prop('disabled', true);
    $(".btn-add-indikator").prop('disabled', true);
    $(".btn-edit-indikator").prop('disabled', true);

    initSelect2Renstra = function (element, pp, dropdown = '') {
        element.select2({
            dropdownParent: dropdown,
            ajax: {
                url: base_url + "/renstra/visi/get_data",
                data: function (params) {
                    return {
                        uraian: params.term,
                        kategori: pp.kategori,
                        id_unit: pp.id_unit,
                        id_daerah: pp.id_daerah,
                        id_parent: pp.id_parent,
                        id_renstra: pp.id_renstra,
                        with_parent: pp.with_parent
                    }
                },
                processResults: function (data, params) {
                    for (var i = 0; i < data.length; i++) {
                        data[i].id = data[i].id_detail_renstra;
                        data[i].id_parent = data[i].id_parent;
                        data[i].text = data[i].uraian;
                        data[i].html = '<div class="text-left"><b>' + data[i].uraian_kategori + ':</b> ' +
                            data[i].uraian + (data[i].kategori_parent ? '<br><b>' + data[i].uraian_kategori_parent + ': ' + data[i].uraian_parent + '</b>' : '') + '</div>';
                    }
                    return {
                        results: data
                    }
                }
            },
            placeholder: 'Pilih ',
            escapeMarkup: function (markup) {
                return markup;
            },
            width: "100%",
            allowClear: true,
            escapeMarkup: function (markup) {
                return markup;
            },
            templateResult: function (data) {
                return data.html;
            },
            templateSelection: function (data) {
                $(data.element).attr('data-sasaran', data.id_parent);
                return data.text;
            }
        });
    }

    drawOption = function (data, id = null) {
        var options = '', flag = [], parent = [];
        for (var i = 0; i < data.length; i++) {
            if (flag[data[i].id_parent]) continue;
            flag[data[i].id_parent] = true;
            parent.push({
                'uraian': data[i]['uraian_parent'],
                'id': data[i].id_parent,
                'kategori': data[i].kategori_parent
            });
        }

        for (var i = 0; i < parent.length; i++) {
            options += "<optgroup label='" + parent[i]['kategori'] + ": " + parent[i]['uraian'] + "'>";
            options += drawChild(data, parent[i].id);
            options += "</optgroup>";
        }

        console.log(options);
        return options;
    }

    drawChild = function (response, id) {
        var options = '';
        $.each(response, function (key, value) {
            if (value['id_parent'] == id) {
                options += "<option ='" + value['id_detail_renstra'] + "'";
                options += ">" + value['uraian'] + "</option>";
            }
        });
        return options;
    }

    initSelect2Renstra_ = function (element, pp) {
        $(element).html("");
        $.ajax({
            url: base_url + "/apps/get_data",
            type: "post",
            data: $.param({
                kategori: pp.kategori,
                id_unit: pp.id_unit,
                id_daerah: pp.id_daerah,
                with_parent: pp.with_parent
            }),
            success: function (response) {
                if (response) {
                    var options = drawOption(response);
                    $(element).html(options);
                }
            }
        });
    }

    initSelect2Unit = function (element, pp, dropdown = '', multiple = false) {
        element.select2({
            dropdownParent: dropdown,
            multiple: multiple,
            ajax: {
                url: base_url + "/apps/get_unit",
                data: function (params) {
                    return {
                        keterangan: params.term,
                        kategori: pp.kategori,
                        id_unit: pp.id_unit
                    }
                },
                processResults: function (data, params) {
                    for (var i = 0; i < data.length; i++) {
                        if (data[i].unit_parent != null) var unit_parent = ((data[i].keterangan != data[i].unit_parent || data[i].unit_parent != 'PEMDA') ? data[i].unit_parent : '');
                        else var unit_parent = '';

                        data[i].id = data[i].id_unit;
                        data[i].text = data[i].keterangan;
                        data[i].html = '<div class="text-uppercase text-left"><b>' + data[i].keterangan + '</b><br>' + unit_parent + '</div>';
                    }
                    return {
                        results: data
                    }
                }
            },
            escapeMarkup: function (markup) {
                return markup;
            },
            width: "100%",
            allowClear: true,
            escapeMarkup: function (markup) {
                return markup;
            },
            templateResult: function (data) {
                return data.html;
            },
            templateSelection: function (data) {
                return data.text;
            }
        });
    }

    initSelect2Daerah = function (element, pp, dropdown = '') {
        element.select2({
            dropdownParent: dropdown,
            ajax: {
                url: base_url + "/apps/get_daerah",
                data: function (params) {
                    return {
                        daerah: params.term,
                        tag: pp.tag,
                        id_daerah: pp.id_daerah
                    }
                },
                processResults: function (data, params) {
                    for (var i = 0; i < data.length; i++) {
                        if (data[i].daerah_parent != null) var daerah_parent = ((data[i].daerah != data[i].daerah_parent || data[i].daerah_parent != 'PEMDA') ? data[i].tag_parent + ' ' + data[i].daerah_parent : '');
                        else var daerah_parent = '';

                        data[i].id = data[i].id_daerah;
                        data[i].text = data[i].daerah;
                        data[i].html = '<div class="text-uppercase text-left"><b>' + data[i].tag + ' ' + data[i].daerah + '</b><br>' + daerah_parent + '</div>';
                    }
                    return {
                        results: data
                    }
                }
            },
            escapeMarkup: function (markup) {
                return markup;
            },
            width: "100%",
            allowClear: true,
            escapeMarkup: function (markup) {
                return markup;
            },
            templateResult: function (data) {
                return data.html;
            },
            templateSelection: function (data) {
                return data.text;
            }
        });
    }

    initSelect2Unsur = function (element, pp, dropdown = '', multiple = false) {
        element.select2({
            dropdownParent: dropdown,
            multiple: multiple,
            responsive: true,
            ajax: {
                url: base_url + "/apps/get_unsur",
                data: function (params) {
                    return {
                        unsur: params.term,
                        tag: pp.tag,
                        id_parent: pp.id_parent,
                        kode_unsur: pp.kode_unsur
                    }
                },
                processResults: function (data, params) {
                    for (var i = 0; i < data.length; i++) {
                        if (data[i].unsur_parent != null) var unsur_parent = ((data[i].unsur != data[i].unsur_parent || data[i].unsur_parent != 'PEMDA') ? data[i].kode_parent + '. ' + data[i].unsur_parent : '');
                        else var unsur_parent = '';

                        data[i].id = data[i].kode_unsur;
                        data[i].text = data[i].unsur;
                        data[i].html = '<div class="text-uppercase text-left"><b>' + data[i].kode_unsur + '. ' + data[i].unsur + '</b><br>' + unsur_parent + '</div>';
                    }
                    return {
                        results: data
                    }
                }
            },
            width: "100%",
            allowClear: true,
            escapeMarkup: function (markup) {
                return markup;
            },
            templateResult: function (data) {
                return data.html;
            },
            templateSelection: function (data) {
                return data.text;
            }
        });
    }

    initSelect2UnsurUnit = function (element, pp, dropdown = '', multiple = false) {
        element.select2({
            dropdownParent: dropdown,
            multiple: multiple,
            responsive: true,
            ajax: {
                url: base_url + "/apps/get_unsur_unit",
                data: function (params) {
                    return {
                        unsur: params.term,
                        tag: pp.tag,
                        id_unit: pp.id_unit,
                        id_renstra: pp.id_renstra,
                        id_parent: pp.id_parent,
                        kode_unsur: pp.kode_unsur
                    }
                },
                processResults: function (data, params) {
                    function displayCode(code) {
                        return pp.tag === 'KG' ? String(code).replace(/^X\.XX\./i, '') : code;
                    }
                    for (var i = 0; i < data.length; i++) {
                        if (data[i].unsur_parent != null) var unsur_parent = ((data[i].unsur != data[i].unsur_parent || data[i].unsur_parent != 'PEMDA') ? displayCode(data[i].kode_parent) + '. ' + data[i].unsur_parent : '');
                        else var unsur_parent = '';

                        data[i].id = data[i].kode_unsur;
                        data[i].text = data[i].unsur;
                        data[i].html = '<div class="text-uppercase text-left"><b>' + displayCode(data[i].kode_unsur) + '. ' + data[i].unsur + '</b><br>' + unsur_parent + '</div>';
                    }
                    return {
                        results: data
                    }
                }
            },
            width: "100%",
            allowClear: true,
            escapeMarkup: function (markup) {
                return markup;
            },
            templateResult: function (data) {
                return data.html;
            },
            templateSelection: function (data) {
                return data.text;
            }
        });
    }

    initSelect2Pegawai = function (element, pp, dropdown = '') {

        element.select2({
            dropdownParent: dropdown,
            ajax: {
                url: base_url + "/apps/get_pegawai",
                data: function (params) {
                    return {
                        nama: params.term,
                        id_unit: pp.id_unit,
                        id_daerah: pp.id_daerah
                    }
                },
                processResults: function (data, params) {
                    for (var i = 0; i < data.length; i++) {

                        data[i].id = data[i].id_pegawai;
                        data[i].text = data[i].nama;
                        data[i].html = '<div class="text-left"><b>' + data[i].nama + '</b>' +
                            '<br>' + data[i].unit.toUpperCase() + '<br>' + data[i].tag_nik + '. ' + data[i].nik + '<br>' +
                            '' + (data[i].jab_struktural ? '<br>Jabatan: ' + data[i].jab_struktural : '') + '</div>';
                    }
                    return {
                        results: data
                    }
                }
            },
            escapeMarkup: function (markup) {
                return markup;
            },
            placeholder: 'Pilih Pegawai',
            width: "100%",
            allowClear: true,
            escapeMarkup: function (markup) {
                return markup;
            },
            templateResult: function (data) {
                return data.html;
            },
            templateSelection: function (data) {
                return data.text;
            }
        });
    }

    initSelect2UnitTag = function (element, pp, dropdown = '', multiple) {
        element.select2({
            dropdownParent: dropdown,
            multiple: multiple,
            placeholder: 'Pilih Unit',
            ajax: {
                url: base_url + "/apps/get_unit",
                data: function (params) {
                    return {
                        keterangan: params.term,
                        kategori: pp.kategori,
                        id_unit: pp.id_unit
                    }
                },
                processResults: function (data, params) {
                    for (var i = 0; i < data.length; i++) {
                        if (data[i].unit_parent != null) var unit_parent = ((data[i].keterangan != data[i].unit_parent || data[i].unit_parent != 'PEMDA') ? data[i].unit_parent : '');
                        else var unit_parent = '';

                        data[i].id = data[i].id_unit + "#" + data[i].keterangan;
                        data[i].text = data[i].keterangan;
                        data[i].html = '<div class="text-uppercase text-left"><b>' + data[i].keterangan + '</b><br>' + unit_parent + '</div>';
                    }
                    return {
                        results: data
                    }
                }
            },
            escapeMarkup: function (markup) {
                return markup;
            },
            width: "100%",
            allowClear: true,
            escapeMarkup: function (markup) {
                return markup;
            },
            templateResult: function (data) {
                return data.html;
            },
            templateSelection: function (data) {
                return data.text;
            }
        });
    }

    initSelect2PegawaiTag = function (element, pp, dropdown = '') {

        element.select2({
            dropdownParent: dropdown,
            ajax: {
                url: base_url + "/apps/get_pegawai",
                data: function (params) {
                    return {
                        nama: params.term,
                        id_unit: pp.id_unit,
                        id_daerah: pp.id_daerah
                    }
                },
                processResults: function (data, params) {
                    for (var i = 0; i < data.length; i++) {

                        data[i].id = data[i].id_pegawai + "#" + data[i].nama + "#" + data[i].jab_struktural;
                        data[i].text = data[i].nama;
                        data[i].html = '<div class="text-left"><b>' + data[i].nama + '</b>' +
                            '<br>' + data[i].unit.toUpperCase() + '<br>' + data[i].tag_nik + '. ' + data[i].nik + '<br>' +
                            '' + (data[i].jab_struktural ? '<br>Jabatan: ' + data[i].jab_struktural : '') + '</div>';
                    }
                    return {
                        results: data
                    }
                }
            },
            escapeMarkup: function (markup) {
                return markup;
            },
            placeholder: 'Pilih Pegawai',
            width: "100%",
            allowClear: true,
            responsive: true,
            escapeMarkup: function (markup) {
                return markup;
            },
            templateResult: function (data) {
                return data.html;
            },
            templateSelection: function (data) {
                return data.text;
            }
        });
    }

    initSelectRenstra = function (element, value) {
        $.ajax({
            url: base_url + "/renstra/visi/get_periode_renstra",
            type: 'post',
            data: {
                'id_unit': 'P010'
            }
        }).then(function (data) {
            if (data) {
                var options = '';
                for (i = 0; i < data.length; i++) {
                    u = data[i];
                    options += '<option value="' + u.id_renstra + '" ';
                    if (u.is_aktif == 1) options += 'selected';
                    options += '>' + u.periode_mulai + ' - ' + u.periode_selesai + '</option>';
                }
                element.html(options);
            }
        });
    }

    initSelectRenstra($("#id_renstra"), $("#id_tmp_renstra").val());
    $("#id_renstra").change(function () {
        var id = $(this).val();
        $.ajax({
            url: base_url + "/renstra/visi/get_data",
            type: 'POST',
            data: {
                kategori: 'VS',
                id_renstra: id
            },
        }).then(function (data) {
            if (data) {
                console.log(id + ' ' + data);
                if (data.length > 0) $("#btn-tambah").prop('disabled', false);
                $(".content-tabs-semester").html("");
                for (var i = 0; i < data.length; i++) {
                    var u = data[i];
                    $('#modalFormRenstra form [name="id_renstra"]').val(u.id_renstra);
                    $('#modalFormRenstra form [name="id_parent"]').val(u.id_detail_renstra);
                    var selectedUnit = $('#id_unit').val() || $('#id_tmp_unit').val() || 'P010';
                    $('input[name="id_unit"]').val(selectedUnit);
                    $('[name="id_daerah"]').val('1');
                    $('[name="id_tmp"]').val(u.id_renstra);
                    $('#id_tmp_renstra').val(u.id_renstra);
                    $('#periode_mulai').val(u.periode_mulai);
                    $('#periode_selesai').val(u.periode_selesai);

                    var options = '', tabs = '', ntabs = '', nstabs = '', stabs = '';
                    for (var j = u.periode_mulai; j <= u.periode_selesai; j++) {
                        options += '<option value="' + j + '" ';
                        options += '>' + j + '</option>';
                        tabs += '<li class="nav-item" data-tahun="' + j + '">' +
                            '<a class="" data-toggle="tab" href="#tahun' + j + '" aria-expanded="false">' + j + '</a></li>';
                        ntabs += '<div class="tab-pane panel-body tab-pane-tahun " id="tahun' + j + '" data-tahun="' + j + '" >\n' +
                            '                    <div class="row">\n' +
                            '                        <div id="table' + j + '"></div>\n' +
                            '                    </div>\n' +
                            '                </div>';
                        stabs += ' <div class="tab-pane tab-pane-tahun " id="tahun' + j + '" data-tahun="' + j + '" role="tabpanel">' +
                            '<div class="tab-base tab-stacked-left" >' +
                            '<ul class="nav nav-tabs nav-tabs-solid nav-tabs-semester" role="tablist">';
                        for (var n = 1; n <= 4; n++) {
                            stabs += '<li class="nav-item" role="presentation" data-tahun="' + j + '"  data-semester="' + n + '">' +
                                '<a class="nav-link" data-toggle="tab" href="#tahun' + j + 'semester' + n + '" role="tab" aria-selected="true">' +
                                ' <span class="hidden-md-down">Triwulan ' + n + '</span><b class="hidden-md-up hide">' + n + '</b></a></li>';
                        }
                        stabs += '</ul><div class="tab-content">';
                        for (var n = 1; n <= 4; n++) {
                            stabs += '<div class="tab-pane tab-pane-semester panel-body ' + ($("#semester_current").val() == n ? 'active' : '') + '" data-semester="' + n + '"  data-tahun="' + j + '" id="tahun' + j + 'semester' + n + '" role="tabpanel">' +
                                '<div class="row"><div id="table' + j + n + '"></div></div></div>';
                        }
                        stabs += '</div></div></div>';
                    }
                    $("#tahun").html(options);
                    // $(".tabs-tahun").html(tabs);
                    // $(".content-tabs-tahun").html(ntabs);
                    //  $(".content-tabs-semester").html(stabs);
                    tabsakip();

                    //$("#tahun").change();
                }
            }
        });

    });
    renstraaktif = function (pp) {
        $('#modalFormRenstra form [name="id_renstra"]').val("");
        $('#modalFormRenstra form [name="id_parent"]').val("");
        $("#btn-tambah").prop('disabled', true);
        $.ajax({
            url: base_url + "/renstra/visi/get_data",
            type: 'POST',
            data: {
                kategori: pp.kategori,
                id_unit: pp.id_unit,
                id_daerah: pp.id_daerah,
                id_renstra: $('#id_renstra').val()
            },
        }).then(function (data) {
            if (data) {
                if (data.length > 0) $("#btn-tambah").prop('disabled', false);
                for (i = 0; i < data.length; i++) {
                    var u = data[i];
                    $('#modalFormRenstra form [name="id_renstra"]').val(u.id_renstra);
                    $('#modalFormRenstra form [name="id_parent"]').val(u.id_detail_renstra);
                    $('[name="id_renstra"]').val(u.id_renstra);
                    if ($("#id_unit").val() == "") $('[name="id_unit"]').val(pp.id_unit);
                    else $('[name="id_unit"]').val($("#id_unit").val());
                    $('[name="id_daerah"]').val(pp.id_daerah);
                }
            }
        });
    }

    renstraaktifrencana = function (pp) {
        $('#modalFormRenstra form [name="id_renstra"]').val("");
        $('#modalFormRenstra form [name="id_parent"]').val("");
        $("#btn-tambah").prop('disabled', true);
        $.ajax({
            url: base_url + "/renstra/visi/get_data",
            type: 'POST',
            data: {
                kategori: pp.kategori,
                id_unit: pp.id_unit,
                id_daerah: pp.id_daerah,
                id_renstra: $('#id_renstra').val() || $('#id_tmp_renstra').val()
            },
        }).then(function (data) {
            if (data) {
                if (data.length > 0) $("#btn-tambah").prop('disabled', false);
                for (i = 0; i < data.length; i++) {
                    var u = data[i];
                    $('#modalFormRenstra form [name="id_renstra"]').val(u.id_renstra);
                    $('[name="id_tmp"]').val(u.id_renstra);
                    var selectedUnit = $('#id_unit').val() || $('#id_tmp_unit').val() || pp.id_unit;
                    $('input[name="id_unit"]').val(selectedUnit);
                    $('[name="id_daerah"]').val(pp.id_daerah);
                    $('[name="id_renstra"]').val(u.id_renstra);
                    $('#id_tmp_renstra').val(u.id_renstra);
                    $('#periode_mulai').val(u.periode_mulai);
                    $('#periode_selesai').val(u.periode_selesai);
                }
            }
        });
    }

    renstraaktifrencanas = function (pp) {
        $('#modalFormRenstra form [name="id_renstra"]').val("");
        $('#modalFormRenstra form [name="id_parent"]').val("");
        $("#btn-tambah").prop('disabled', true);
        $.ajax({
            url: base_url + "/renstra/visi/get_data",
            type: 'POST',
            data: {
                kategori: pp.kategori,
                id_unit: pp.id_unit,
                id_daerah: pp.id_daerah,
                id_renstra: $('#id_tmp_renstra').val()
            },
        }).then(function (data) {
            if (data) {
                if (data.length > 0) $("#btn-tambah").prop('disabled', false);
                for (i = 0; i < data.length; i++) {
                    var u = data[i];
                    $('#modalFormRenstra form [name="id_renstra"]').val(u.id_renstra);
                    $('[name="id_tmp"]').val(u.id_renstra);
                    $('[name="id_unit"]').val(pp.id_unit);
                    $('[name="id_daerah"]').val(pp.id_daerah);
                    $('[name="id_renstra"]').val(u.id_renstra);
                    $('#id_tmp_renstra').val(u.id_renstra);
                    $('#periode_mulai').val(u.periode_mulai);
                    $('#periode_selesai').val(u.periode_selesai);
                }
                tabsakip();
            }
        });
    }

    enablekinerja = function () {
        $("#idtmpprogress").val(0);
        $.ajax({
            url: base_url + "/apps/get_setting_renstra?tag=kinerja",
            type: 'GET'
        }).then(function (data) {
            if (data) {
                $("#idtmpprogress").val(1);
            }
        });

    }
    enablerenstra = function () {
        $("#idtmpset").val(0);
        $.ajax({
            url: base_url + "/apps/get_setting_renstra",
            type: 'POST'
        }).then(function (data) {
            $("#idtmpset").val(Number(data) === 1 ? 1 : 0);
            $(document).trigger("renstra:setting-changed");
        });

    }


    enablerenstra();
    enablekinerja();

    nourut = function (element, pp) {
        $.ajax({
            url: base_url + "/apps/get_urut",
            type: 'POST',
            data: {
                id_parent: pp.id_parent,
                id_unit: pp.id_unit,
                kategori: pp.kategori
            },
        }).then(function (data) {
            if (data) {
                element.val(data.last_mr);
                console.log(element.val());
            }
        });
    }

    redirect=function(site) {
        window.location.href = site;
    }

    formatCurrency=function(amount, decimalSeparator, thousandsSeparator, nDecimalDigits) {
        var num = parseFloat(amount);
        decimalSeparator = decimalSeparator || '.';
        thousandsSeparator = thousandsSeparator || ',';
        nDecimalDigits = nDecimalDigits == null ? 2 : nDecimalDigits;
        var fixed = num.toFixed(nDecimalDigits);
        var parts = new RegExp('^(-?\\d{1,3})((?:\\d{3})+)(\\.(\\d{' + nDecimalDigits + '}))?$').exec(fixed);
        if (parts) {
            return parts[1] + parts[2].replace(/\d{3}/g, thousandsSeparator + '$&') + (parts[4] ? decimalSeparator + parts[4] : '');
        } else {
            return fixed.replace('.', decimalSeparator);
        }
    }
})
