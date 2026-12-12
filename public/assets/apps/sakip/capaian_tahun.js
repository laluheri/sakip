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

    $('#modalFormRenstraKinerja').on('hidden.bs.modal', function (e) {
        $("#modalFormRenstraKinerja form")[0].reset();
        $('#modalFormRenstraKinerja form [name="id_unit"]').val($("#id_unit").val());
        $('#modalFormRenstraKinerja form [name="id_daerah"]').val($("#id_daerah").val());
        $("#modalFormRenstraKinerja form [name='id_parent']").val("");
        $("#modalFormRenstraKinerja form [name='id_ik']").val("");
        $("#modalFormRenstraKinerja form [name='id_detail_renstra']").val("");
        $("#modalFormRenstraKinerja form [name='id_kinerja_renstra']").val("");
    });

    $('#modalFormRenstraKinerja form').submit(function (e) {
        e.preventDefault();
        var formData = new FormData($('#modalFormRenstraKinerja form')[0]);
        $("#modalFormRenstraKinerja button").prop("disabled", true);
        $.ajax({
            url: base_url + "/sakip/capaian/savetahunan",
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
                $("#modalFormRenstraKinerja").modal("hide");
                tabsakip();
            },
            complete: function () {
                $("#modalFormRenstraKinerja button").prop("disabled", false);
            }
        })
    });
    formindikator =  function(obj){
        if($("#id_unit").val()==null) $("#id_unit").val($("#id_tmp_unit").val());
        for (var key in obj) {
            try {
                $('#modalFormRenstraKinerja .lbl-'+key).html(obj[key]);
                $('#modalFormRenstraKinerja [name="'+key+'"]').val(obj[key]);
            } catch (err) {
            }
        }
        $("#modalFormRenstraKinerja [name='id_unit']").val($("#id_unit").val());
        if(obj.kinerja) {
            obj.kinerja.forEach(function (item) {
                $('#modalFormRenstraKinerja form [name="id_kinerja_renstra[' + item.tahun + ']"]').val(item.id_kinerja_renstra);
                $('#modalFormRenstraKinerja form [name="target[' + item.tahun + ']"]').val(item.target_renstra);
                $('#modalFormRenstraKinerja form [name="realisasi[' + item.tahun + ']"]').val(item.realisasi_renstra);
            });
        }

        disableTargetKinerja(obj);
    }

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
                   /* if(value.urut_ik) urut_ik = value.urut_ik;
                    else urut_ik = (value.kode_urut_kategori?value.kode_urut_kategori:"");*/
                    urut_ik = (value.kode_urut_kategori ? value.kode_urut_kategori : "");
                    kode_urut = '<b><span class="text-black"> ' + urut + '#' + urut_ik + '.'+n+'</span></b>';

                    var kurut=urut + '#' + urut_ik;

                    if($("#kategori_unit").val()=='pemda') {
                        if (value.is_aktif_renstra == 1) {
                            btnact += "<button class='btn btn-icon btn-default text-danger btn-edit' data-kode_urut='" + kurut + "' data-id='" + value.id_detail_renstra + "' data-urut='" + n + "' data-kategori='" + value.kategori + "' data-id_parent='" + value.id_parent + "' data-toggle='tooltip' title='Edit Capaian'><i class='fa fa-edit'></i></button>";
                            var uraian = ' <a href="#" class=\'btn-edit text-black\' data-kode_urut="' + kurut + '" data-id="' + value.id_detail_renstra + '" data-urut="' + n + '"  data-kategori="' + value.kategori + '" data-id_parent="' + value.id_parent + '"><span style="border-bottom:dashed 1px #999999">' + value.uraian + '</span></a>';
                        }else var uraian = value.uraian;
                    }else var uraian =  value.uraian;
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

                   for (var tahun = $("#periode_mulai").val(); tahun <= $("#periode_selesai").val(); tahun++) {
                       if (value.kinerja) {
                           target_renstra='-';realisasi_renstra='-';
                           value.kinerja.forEach(function (item) {
                               if (item.tahun == tahun) {
                                   target_renstra = (item.target_renstra == null ? '-' : parseFloat(item.target_renstra).toFixed(2));
                                   realisasi_renstra = (item.realisasi_renstra == null ? '-' : parseFloat(item.realisasi_renstra).toFixed(2));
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
        if($("#kategori_unit").val()=='pemda') $(".opd").hide();
        else $(".opd").show();

        $('#div-sakip').html("");
        if ($.fn.DataTable.isDataTable("table.display")) $("table.display").DataTable().destroy();
        var url = base_url + "/sakip/capaian/grid";
        var param = {
            "id_renstra":$("#id_tmp_renstra").val(),
            "id_unit":$("#id_unit").val(), "id_daerah":$("#id_daerah").val(),"kategori_unit":$("#kategori_unit").val(),
            "with_parent":1,"with_periode":1,"with_ik":1,'with_kinerja':1,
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
                    t += '<th colspan="2">Kinerja ' + tahun + '</th>';
                }
                t +='<th rowspan="2">Pengampu</th></tr><tr>';
                for (var tahun = $("#periode_mulai").val(); tahun <= $("#periode_selesai").val(); tahun++) {
                    t += '<th>Target</th><th>Realisasi</th>';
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

            $(document).on('click', '#tb-sakip .btn-edit', function () {
                var tr = $(this).parents("tr").hasClass("child") ? $(this).parents("tr").prev(): $(this).parents("tr");
                // var aData = oTable.row(tr).data();
                var d = $(this).closest('tr').find('input[type="hidden"]').val();
                var obj = JSON.parse(d);

                formindikator(obj);

                $('#modalFormRenstraKinerja .lbl-kode_urut').html($(this).data('kode_urut'));
                $("#modalFormRenstraKinerja [name='id_unit']").val($("#id_unit").val());
                $('#modalFormRenstraKinerja [name="kode_urut"]').val($(this).data('kode_urut'));
                $('#modalFormRenstraKinerja [name="urut"]').val($(this).data('urut'));
                $('#modalFormRenstraKinerja .lbl-judul').html('Edit Capaian '+ obj.kategori);
                $('#modalFormRenstraKinerja .lbl-uraian').html(obj.uraian_parent);

                $("#modalFormRenstraKinerja").modal("show");

            });
           // enablerenstra();

        })
            .always(function () {

            });

    }

    tabsakip();

    $('#demo-custom-toolbar').appendTo($("div.newtoolbar"));

    function disableTargetKinerja(data){
        if(data.periode_status) {
            var periode_status_list = data.periode_status.split(",");
            periode_status_list.forEach(function (item) {
                var status = item.split("|");
                $('#modalFormRenstraKinerja form [name="id_kinerja_renstra[' + status[0] + ']"]').prop("disabled", status[1] == '0');
                $('#modalFormRenstraKinerja form [name="target[' + status[0] + ']"]').prop("disabled", true);
                $('#modalFormRenstraKinerja form [name="realisasi[' + status[0] + ']"]').prop("disabled", status[1] == '0');
                /*$('#modalFormRenstraKinerja form [name="id_anggaran_renstra[' + status[0] + ']"]').prop("disabled", status[1] == '0');
                $('#modalFormRenstraKinerja form [name="anggaran[' + status[0] + ']"]').prop("disabled", status[1] == '0');
                $('#modalFormRenstraKinerja form [name="sumber_dana[' + status[0] + ']"]').prop("disabled", status[1] == '0');*/
            });
        }
    }


    $("#id_unit").on('change',function(){
        tabsakip();
    });
    $("#id_daerah").on('change',function(){
        tabsakip();
    });

});