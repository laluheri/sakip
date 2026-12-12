$(document).ready(function () {
    var periodeMulai = $("#periode_mulai").val();
    var periodeSelesai = $("#periode_selesai").val();
    var periodeCurrent = $("#periode_current").val();
    $(".rupiah").maskMoney({thousands:'.', decimal:',', allowZero:true, prefix:'Rp ', precision:0});
    $('#modalFormRenstra').on('hidden.bs.modal', function (e) {
        $("#modalFormRenstra form")[0].reset();
        $("#modalFormRenstra form [name='id_detail_renstra']").val("");
        $("#modalFormRenstra .modal-title").html("Tambah Sasaran");
    });
    $('#modalFormRenstra form').submit(function (e) {
        e.preventDefault();
        $("#modalFormRenstra form input.rupiah").val(function (){
            return $(this).maskMoney('unmasked')[0];
        });
        var formData = new FormData($('#modalFormRenstra form')[0]);
        $("#modalFormRenstra button").prop("disabled", true);
        $.ajax({
            url: base_url + "renstra/pk/program/saveanggaran",
            type: "post",
            processData: false,
            contentType: false,
            data: formData,
            success: function (response) {
                if(response.type == 'success') {
                    $("#modalFormRenstra").modal("hide");
                    toastr.success('Berhasil', response.message, {showMethod: "slideDown", progressBar: "true"});
                    dTable[tahunAksi].ajax.reload();
                }else{
                    toastr.error('Terjadi Kegagalan', response.message, {showMethod: "slideDown", progressBar: "true"});
                }
            },
            complete: function () {
                $("#modalFormRenstra button").prop("disabled", false);
                $("#modalFormRenstra form input.rupiah").maskMoney('mask');
            }
        })
    });
    $(".nav-tabs-tahun li").click(function (){
        initTable($(this).data("tahun"));
    });
    var dTable = {};
    for(var i=periodeMulai; i<=periodeSelesai; i++){
        dTable[i] = null;
        if(i == periodeCurrent) initTable(i);
    }
    function initTable (tahun) {
        if(dTable[tahun] != null) {
            dTable[tahun].draw();
            return;
        }
        var tableMisiGroupColumn = 1;
        dTable[tahun] = $('#tableMisi'+tahun).DataTable({
            ajax: {
                url : base_url + "renstra/pk/program/gridanggaran",
                type: "post",
                data: function (param) {
                    return $.extend( {}, param, {"tahun":tahun});
                }
            },
            autoWidth: false,
            columns: [
                {
                    data: "urut",
                    class:'text-center',
                    width: "60px",
                },
                {
                    data: "uraian_parent",
                    width: "60px",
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
                    width: "100px",
                    class: "text-right",
                    render: function (data, type, row) {
                        return formatCurrency(row.target_renstra, ",", ".");
                    }
                },
                {
                    data: "target_rkt",
                    width: "100px",
                    class: "text-right",
                    render: function (data, type, row){
                        return row.target_rkt ? (formatCurrency(row.target_rkt, ",", ".") + (parseFloat(row.target_renstra) > parseFloat(row.target_rkt) ? "<i class='fa fa-arrow-down text-danger'></i>" : (parseFloat(row.target_renstra) < parseFloat(row.target_rkt) ? "<i class='fa fa-arrow-up text-success'></i>" : ""))) : "-";
                    }
                },
                {
                    data: "target_pk",
                    width: "100px",
                    class: "text-right",
                    render: function (data, type, row){
                        return row.target_pk ? (formatCurrency(row.target_pk, ",", ".") + (parseFloat(row.target_renstra) > parseFloat(row.target_pk) ? "<i class='fa fa-arrow-down text-danger'></i>" : (parseFloat(row.target_renstra) < parseFloat(row.target_pk) ? "<i class='fa fa-arrow-up text-success'></i>" : ""))) : "-";
                    }
                },
                {
                    data: null,
                    width: "80px",
                    class:'text-center',
                    render: function (data, type, row) {
                        return "" +
                            (row.is_aktif_parent == '1' ? "<button class='btn btn-xs btn-pure btn-success btn-edit-renstra' data-toggle='tooltip' title='Edit Rencana Kinerja Tahunan Indikator Kinerja'><i class='icon wb-edit'></i></button>" : "");
                    }
                }
            ],
            columnDefs: [
                { visible: false, targets: tableMisiGroupColumn }
            ],
            order: [[ tableMisiGroupColumn, 'asc' ]],
            drawCallback: function (settings) {
                //group row
                var api = this.api();
                var rows = api.rows( {page:'current'} ).nodes();
                var last=null;

                api.column(tableMisiGroupColumn, {page:'current'} ).data().each( function ( group, i ) {
                    if ( last !== group ) {
                        var tahun = $(rows).parents(".tab-pane").data('tahun');
                        var data = dTable[tahun].row( $(rows).eq( i ) ).data();
                        $(rows).eq( i ).before(
                            '<tr class="group '+(data.is_aktif_parent == '1' ? 'bg-green-100' : "bg-grey-100")+'" style="border-top: 3px solid #000!important;">' +
                            '<th colspan="6" style="vertical-align: middle;"><h5 class="m-0">Sasaran : <span style="font-weight: 600">'+group+'</span></h5></th>' +
                            '</tr>'
                        );
                        last = group;
                    }
                });

                $("[data-toggle='tooltip']").tooltip();
            }
        });
    }
    //region renstra
    var tahunAksi = null;
    $(document).on("click", ".btn-edit-renstra", function () {
        var tahun = $(this).parents(".tab-pane").data('tahun');
        tahunAksi = tahun;
        var data = dTable[tahun].row( $(this).parents("tr") ).data();

        $('#modalFormRenstra form [name="id_detail_renstra"]').val(data.id_detail_renstra);
        $('#modalFormRenstra form [name="id_anggaran_renstra"]').val(data.id_anggaran_renstra);
        $('#modalFormRenstra form [name="uraian"]').val(data.uraian);
        $('#modalFormRenstra form [name="target_renstra"]').val(data.target_renstra);
        $('#modalFormRenstra form [name="target_rkt"]').val(data.target_rkt);
        $('#modalFormRenstra form [name="target_pk"]').val(data.target_pk ? data.target_pk : (data.target_rkt ? data.target_rkt : data.target_renstra));
        $("#modalFormRenstra form input.rupiah").maskMoney('mask');

        $("#modalFormRenstra .modal-title").html("Edit Perjanjian Kinerja Anggaran Program" );
        $('#modalFormRenstra').modal("show");
    });
    //endregion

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
});