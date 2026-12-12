$(document).ready(function () {
    var periodeMulai = $("#periode_mulai").val();
    var periodeSelesai = $("#periode_selesai").val();
    var periodeCurrent = $("#periode_current").val();
    var semesterCurrent = $("#semester_current").val();
    $(".rupiah").maskMoney({thousands:'.', decimal:',', allowZero:true, prefix:'Rp ', precision:0});
    $('#modalFormRenstra').on('hidden.bs.modal', function (e) {
        $("#modalFormRenstra form")[0].reset();
        $('#modalFormRenstra form [name="id_detail_renstra"]').val("");
        $('#modalFormRenstra form [name="id_anggaran_renstra"]').val("");
        $('#modalFormRenstra form [name="id_parent"]').val("");
        $('#modalFormRenstra form [name="id_semester"]').val("");
        $("#modalFormRenstra .modal-title").html("Edit Realisasi Anggaran Kegiatan");
    });
    $('#modalFormRenstra form').submit(function (e) {
        e.preventDefault();
        $("#modalFormRenstra form input.rupiah").val(function (){
            return $(this).maskMoney('unmasked')[0];
        });
        var formData = new FormData($('#modalFormRenstra form')[0]);
        $("#modalFormRenstra button").prop("disabled", true);
        $.ajax({
            url: base_url + "/capaian/rencana/saverealisasi",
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
                dTable[currentTahun][currentSemester].ajax.reload();
            },
            complete: function () {
                $("#modalFormRenstra button").prop("disabled", false);
                $("#modalFormRenstra form input.rupiah").maskMoney('mask');
            }
        })
    });
    var currentTahun = periodeCurrent;
    var currentSemester = semesterCurrent;
    $(".nav-tabs-tahun li").click(function (){
        var tahun = $(this).data("tahun");
        var semester = $(".tab-pane-tahun[data-tahun='"+tahun+"']").find(".tab-pane-semester.active").data("semester");
        currentTahun = tahun;
        currentSemester = semester;
        initTable(tahun, semester);
    });
    $(".nav-tabs-semester li").click(function (e){
        e.preventDefault();
       // $(this).tab('show');
        var semester = $(this).data("semester");
        currentSemester = semester;
        initTable(currentTahun, semester);
    });

    var dTable = {};
    for(var i=periodeMulai; i<=periodeSelesai; i++){
        dTable[i] = {};
    }
    initTable(currentTahun, currentSemester);

    function initTable (tahun,semester) {
        if (dTable[tahun] && dTable[tahun][semester] != null) {
            dTable[tahun][semester].draw();
            return;
        }
        var tableMisiGroupColumn = 1;
        dTable[tahun][semester] = $('#tableMisi'+tahun+""+semester).DataTable({
            ajax: {
                url : base_url + "/capaian/rencana/gridanggaran",
                type: "post",
                data: function (param) {
                    return $.extend( {}, param, {"tahun":tahun, "id_semester": semester,
                        "kategori":$("#kategori").val(),
                        "id_unit":$("#id_unit").val(), "id_daerah":$("#id_daerah").val(),
                        'with_parent':true
                    });
                }
            },
            autoWidth: false,
            columns: [
                {
                    data: "urut"
                },
                {
                    data: "uraian_parent"
                },
                {
                    data: "uraian",
                    orderable: false,
                    render: function (data, type, row){
                        return row.uraian;
                    }
                },
                {
                    data: "target_renstra",
                    class: "text-right",
                    render: function (data, type, row) {
                        return formatCurrency(row.target_renstra, ",", ".");
                    }
                },
                {
                    data: "realisasi_renstra",
                    class: "text-right",
                    render: function (data, type, row){
                        return row.realisasi_renstra ?
                            (parseFloat(row.target_renstra) > parseFloat(row.realisasi_renstra) ? formatCurrency(row.realisasi_renstra, ",", ".") + "<i class='fa fa-arrow-down text-danger'></i>" :
                                (parseFloat(row.target_renstra) < parseFloat(row.realisasi_renstra) ? formatCurrency(row.realisasi_renstra, ",", ".") + "<i class='fa fa-arrow-up text-success'></i>" : formatCurrency(row.realisasi_renstra, ",", "."))) : "-";
                    }
                },
                {
                    data: null,
                    class: "text-right",
                    render: function (data, type, row){
                        return row.realisasi_renstra ? (((row.realisasi_renstra/row.target_renstra) * 100).toFixed(2) + "%") : "-";
                    }
                },
                {
                    data: null,
                    render: function (data, type, row) {
                        return "" +
                            (row.is_aktif_parent == '1' ? "<button class='btn btn-xs btn-icon btn-primary btn-edit-capaian' data-toggle='tooltip' title='Edit Realisasi Anggaran Kegiatan'><i class='fa fa-edit'></i></button>" : "");
                    }
                }
            ],
            rowGroup: {
                dataSrc: [ 'uraian_parent']
            },
            columnDefs: [ {
                targets: [ 1],
                visible: false
            } ],
            drawCallback: function (settings) {
                //group row
                /*var api = this.api();
                var rows = api.rows( {page:'current'} ).nodes();
                var last=null;

                api.column(tableMisiGroupColumn, {page:'current'} ).data().each( function ( group, i ) {
                    if ( last !== group ) {
                        var tahun = $(rows).parents(".tab-pane-tahun").data('tahun');
                        var semester = $(rows).parents(".tab-pane-semester").data('semester');
                        var data = dTable[tahun][semester].row( $(rows).eq( i ) ).data();
                        $(rows).eq( i ).before(
                            '<tr class="group '+(data.is_aktif_parent == '1' ? 'bg-green-100' : "bg-grey-100")+'" style="border-top: 3px solid #000!important;">' +
                            '<th colspan="6" style="vertical-align: middle;"><h5 class="m-0">Sasaran : <span style="font-weight: 600">'+group+'</span></h5></th>' +
                            '</tr>'
                        );
                        last = group;
                    }
                });

                $("[data-toggle='tooltip']").tooltip();*/
            }
        });
    }

    $(document).on("click", ".btn-edit-capaian", function () {
        var data = dTable[currentTahun][currentSemester].row( $(this).parents("tr") ).data();

        $('#modalFormRenstra form [name="id_detail_renstra"]').val(data.id_detail_renstra);
        $('#modalFormRenstra form [name="id_anggaran_renstra"]').val(data.id_anggaran_renstra_triwulan ? data.id_anggaran_renstra_triwulan : "");
        $('#modalFormRenstra form [name="id_parent"]').val(data.id_anggaran_renstra);
        $('#modalFormRenstra form [name="id_semester"]').val(currentSemester);
        $('#modalFormRenstra form [name="uraian"]').val(data.uraian);
        $('#modalFormRenstra form [name="target_renstra"]').val(data.target_renstra);
        $('#modalFormRenstra form [name="realisasi_renstra"]').val(data.realisasi_renstra ? data.realisasi_renstra : "");
        $('#modalFormRenstra form [name="catatan_realisasi"]').val(data.catatan_realisasi ? data.catatan_realisasi : "");
        $("#modalFormRenstra form input.rupiah").maskMoney('mask');

        $("#modalFormRenstra .def-semester").html("Triwulan - " + currentSemester);
        $("#modalFormRenstra .modal-title").html("Edit Capaian Indikator Kinerja Triwulan - " + currentSemester);
        $('#modalFormRenstra').modal("show");
    });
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

    var param = {
        kategori :'VS',
        id_unit:$("#id_unit").val(),
        id_daerah:$("#id_daerah").val()
    }

    renstraaktif(param);

    $("#id_unit").on('change',function(){
        $('[name="id_unit"]').val($("#id_unit").val());
        $('[name="id_daerah"]').val($("#id_daerah").val());
        var param = {
            kategori :'VS',
            id_unit:$("#id_unit").val(),
            id_daerah:$("#id_daerah").val()
        }
        renstraaktif(param);
        dTable[currentTahun][currentSemester].ajax.reload();
    });

    $("#id_daerah").on('change',function(){
        $('[name="id_unit"]').val($("#id_unit").val());
        $('[name="id_daerah"]').val($("#id_daerah").val());
        var param = {
            kategori :'VS',
            id_unit:$("#id_unit").val(),
            id_daerah:$("#id_daerah").val()
        }
        renstraaktif(param);
        dTable[currentTahun][currentSemester].ajax.reload();
    })
});