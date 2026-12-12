$(document).ready(function () {
    var periodeMulai = $("#periode_mulai").val();
    var periodeSelesai = $("#periode_selesai").val();
    $(".rupiah").maskMoney({thousands:'.', decimal:',', allowZero:true, prefix:'Rp ', precision:0});
    $('#modalFormRenstraAnggaran').on('hidden.bs.modal', function (e) {
        $("#modalFormRenstraAnggaran form")[0].reset();
        $("#modalFormRenstraAnggaran form [name='id_detail_renstra']").val("");
        $("#modalFormRenstraAnggaran .modal-title").html("Tambah Anggaran Kegiatan");
    });
    $('#modalFormRenstraAnggaran form').submit(function (e) {
        e.preventDefault();
        $("#modalFormRenstraAnggaran form input[name^='anggaran']").val(function (){
            return $(this).maskMoney('unmasked')[0];
        });
        var formData = new FormData($('#modalFormRenstraAnggaran form')[0]);

        $("#modalFormRenstraAnggaran button").prop("disabled", true);
        $.ajax({
            url: base_url + "renstra/program/saveanggaran",
            type: "post",
            processData: false,
            contentType: false,
            data: formData,
            success: function (response) {
                if(response.type == 'success') {
                    $("#modalFormRenstraAnggaran").modal("hide");
                    toastr.success('Berhasil', response.message, {showMethod: "slideDown", progressBar: "true"});
                    dTable.ajax.reload();
                }else{
                    toastr.error('Terjadi Kegagalan', response.message, {showMethod: "slideDown", progressBar: "true"});
                }
            },
            complete: function () {
                $("#modalFormRenstraAnggaran button").prop("disabled", false);
                $("#modalFormRenstraAnggaran form input[name^='anggaran']").maskMoney('mask');
            }
        })
    });
    var tableMisiGroupColumn = 1;
    var columnAnggaran = [];
    var perideArray = []
    for (var i=periodeMulai; i<=periodeSelesai; i++) perideArray.push(i);
    perideArray.forEach(function (tahun){
        columnAnggaran.push({
            data: null,
            class: "text-center",
            render: function (data, type, row) {
                var anggaran = null;
                row.anggaran.forEach(function (item, index){
                    if(item.tahun == tahun){
                        anggaran = item;
                    }
                });
                return anggaran && anggaran.sumber_dana ? anggaran.sumber_dana : "-";
            }
        }, {
            data: null,
            class: "text-right",
            render: function (data, type, row) {
                var anggaran = null;
                row.anggaran.forEach(function (item, index){
                    if(item.tahun == tahun){
                        anggaran = item;
                    }
                });
                return anggaran && anggaran.target_renstra ? formatCurrency(anggaran.target_renstra, ",", ".") : "-";
            }
        });
    });
    var dTable = $('#tableMisi').DataTable({
        ajax: {
            url: base_url + "renstra/program/grid",
            type: "post",
            data: function (param) {
                return $.extend({}, param, {"show_anggaran": "true"});
            }
        },
        autoWidth: false,
        // responsive: true,
        columns: [
            {
                data: "urut",
                class: 'text-center',
                width: "60px",
            },
            {
                data: "uraian_parent",
                width: "60px",
            },
            {
                data: "uraian",
                orderable: false,
            },
        ].concat(columnAnggaran, [{
            data: null,
            width: "80px",
            class: 'text-center',
            render: function (data, type, row) {
                return "" +
                    (row.is_aktif_parent == '1' ? "<button class='btn btn-xs btn-pure btn-success btn-edit-anggaran' data-toggle='tooltip' title='Edit Anggaran'><i class='icon wb-edit'></i></button>" : "");
            }
        }]),
        columnDefs: [
            {"visible": false, "targets": tableMisiGroupColumn},
        ],
        order: [[tableMisiGroupColumn, 'asc']],
        drawCallback: function (settings) {
            //group row
            var api = this.api();
            var rows = api.rows( {page:'current'} ).nodes();
            var last=null;

            api.column(tableMisiGroupColumn, {page:'current'} ).data().each( function ( group, i ) {
                if ( last !== group ) {
                    var data = dTable.row( $(rows).eq( i ) ).data();
                    $(rows).eq( i ).before(
                        '<tr class="group '+(data.is_aktif_parent == '1' ? 'bg-green-200' : "bg-grey-100")+'" style="border-top: 3px solid #000!important;">' +
                        '<th colspan="'+(columnAnggaran.length + 3)+'" style="vertical-align: middle;"><h5 class="m-0">Sasaran: <span style="font-weight: 600">'+group+'</span></h5></th>' +
                        '</tr>'
                    );
                    last = group;
                }
            });
            $("#tableMisi .btn-edit-anggaran").click(function () {
                var data = dTable.row( $(this).parents("tr") ).data();

                $('#modalFormRenstraAnggaran form [name="id_detail_renstra"]').val(data.id_detail_renstra);
                data.anggaran.forEach(function (item){
                    $('#modalFormRenstraAnggaran form [name="id_anggaran_renstra['+item.tahun+']"]').val(item.id_anggaran_renstra);
                    $('#modalFormRenstraAnggaran form [name="anggaran['+item.tahun+']"]').val(item.target_renstra);
                    $('#modalFormRenstraAnggaran form [name="sumber_dana['+item.tahun+']"]').val(item.sumber_dana);
                });
                $("#modalFormRenstraAnggaran form input[name^='anggaran']").maskMoney('mask');

                $('#modalFormRenstraAnggaran form .select2').trigger("change.select2");
                $("#modalFormRenstraAnggaran .modal-title").html("Edit Anggaran Program");
                $('#modalFormRenstraAnggaran').modal("show");
            });
            $("[data-toggle='tooltip']").tooltip();
        }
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
});