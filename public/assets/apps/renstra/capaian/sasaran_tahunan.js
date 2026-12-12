$(document).ready(function () {
    var periodeMulai = $("#periode_mulai").val();
    var periodeSelesai = $("#periode_selesai").val();
    var periodeCurrent = $("#periode_current").val();
    $('#modalFormRenstra').on('hidden.bs.modal', function (e) {
        $("#modalFormRenstra form")[0].reset();
        $('#modalFormRenstra form [name="id_detail_renstra"]').val("");
        $('#modalFormRenstra form [name="id_kinerja_renstra"]').val("");
        $('#modalFormRenstra form [name="id_parent"]').val("");
        $('#modalFormRenstra form [name="id_semester"]').val("");
        $("#modalFormRenstra .modal-title").html("Tambah Sasaran");
    });
    $('#modalFormRenstra form').submit(function (e) {
        e.preventDefault();
        var formData = new FormData($('#modalFormRenstra form')[0]);
        $("#modalFormRenstra button").prop("disabled", true);
        $.ajax({
            url: base_url + "renstra/capaian/sasaran/save",
            type: "post",
            processData: false,
            contentType: false,
            data: formData,
            success: function (response) {
                if(response.type == 'success') {
                    $("#modalFormRenstra").modal("hide");
                    toastr.success('Berhasil', response.message, {showMethod: "slideDown", progressBar: "true"});
                    dTable[currentTahun].ajax.reload();
                }else{
                    toastr.error('Terjadi Kegagalan', response.message, {showMethod: "slideDown", progressBar: "true"});
                }
            },
            complete: function () {
                $("#modalFormRenstra button").prop("disabled", false);
            }
        })
    });
    var currentTahun = periodeCurrent;
    $(".nav-tabs-tahun li").click(function (e){
        e.preventDefault();
        $(this).tab('show');
        var tahun = $(this).data("tahun");
        currentTahun = tahun;
        initTable(tahun);
    });


    var dTable = {};
    for(var i=periodeMulai; i<=periodeSelesai; i++){
        dTable[i] = {};
    }
    initTable(currentTahun);

    function initTable (tahun) {
       if (dTable[tahun]== null) {
            dTable[tahun].draw();
            return;
        }
        var tableMisiGroupColumn = 1;
        dTable[tahun] = $('#tableMisi'+tahun).DataTable({
            ajax: {
                url : base_url + "renstra/capaian/sasaran/gridindikator",
                type: "post",
                data: function (param) {
                    return $.extend( {}, param, {"tahun":tahun});
                }
            },
            destroy:true,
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
                    data: "satuan",
                    width: "100px",
                    class: "text-center"
                },
                {
                    data: "is_iku",
                    width: "60px",
                    class: "text-center",
                    render: function (data, type, row){
                        return row.is_iku == '1' ? "<i class='fa fa-check-square-o text-success'></i>" : "<i class='fa fa-square-o text-warning'></i>";
                    }
                },
                {
                    data: "target_renstra",
                    width: "100px",
                    class: "text-right",
                    render: function (data, type, row){
                        return row.target_renstra ? row.target_renstra : "-";
                    }
                },
                
                {
                    data: "realisasi_renstra",
                    width: "100px",
                    class: "text-right",
                    render: function (data, type, row){
                        return row.realisasi_renstra && row.target_renstra ?
                            (parseFloat(row.target_renstra) > parseFloat(row.realisasi_renstra) ? row.realisasi_renstra + "<i class='fa fa-arrow-down text-danger'></i>" :
                                (parseFloat(row.target_renstra) < parseFloat(row.realisasi_renstra) ? row.realisasi_renstra + "<i class='fa fa-arrow-up text-success'></i>" : row.realisasi_renstra)) : (row.realisasi_renstra ? row.realisasi_renstra : "-");
                    }
                },
                {
                    data: null,
                    width: "100px",
                    class: "text-right",
                    render: function (data, type, row){
                        return row.realisasi_renstra && row.target_renstra ? (((row.realisasi_renstra/row.target_renstra) * 100).toFixed(2) + "%") : "-";
                    }
                },
                {
                    data: null,
                    width: "80px",
                    class:'text-center',
                    render: function (data, type, row) {
                        return "" +
                            (row.is_aktif_parent == '1' ? "<button class='btn btn-xs btn-pure btn-success btn-edit-capaian' data-toggle='tooltip' title='Edit Capaian Indikator Kinerja'><i class='icon wb-pencil'></i></button>" : "");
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
                        var tahun = $(rows).parents(".tab-pane-tahun").data('tahun');
                        var data = dTable[tahun].row( $(rows).eq( i ) ).data();
                        $(rows).eq( i ).before(
                            '<tr class="group '+(data.is_aktif_parent == '1' ? 'bg-green-100' : "bg-grey-100")+'" style="border-top: 3px solid #000!important;">' +
                            '<th colspan="8" style="vertical-align: middle;"><h5 class="m-0">Sasaran : <span style="font-weight: 600">'+group+'</span></h5></th>' +
                            '</tr>'
                        );
                        last = group;
                    }
                });

                $("[data-toggle='tooltip']").tooltip();
            }
        });
    }

    $(document).on("click", ".btn-edit-capaian", function () {
        var data = dTable[currentTahun].row( $(this).parents("tr") ).data();

        $('#modalFormRenstra form [name="id_detail_renstra"]').val(data.id_detail_renstra);
        $('#modalFormRenstra form [name="id_kinerja_renstra"]').val(data.id_kinerja_renstra ? data.id_kinerja_renstra: "");
        $('#modalFormRenstra form [name="id_parent"]').val("");
        $('#modalFormRenstra form [name="id_semester"]').val("");
        $('#modalFormRenstra form [name="uraian"]').val(data.uraian);
        $('#modalFormRenstra form [name="target_renstra"]').val(data.target_renstra);
        $('#modalFormRenstra form [name="realisasi_renstra"]').val(data.realisasi_renstra ? data.realisasi_renstra : "");
        $('#modalFormRenstra form [name="catatan_realisasi"]').val(data.catatan_realisasi ? data.catatan_realisasi : "");

        $("#modalFormRenstra .modal-title").html("Edit Capaian Indikator Kinerja Tahunan - " + currentTahun);
        $('#modalFormRenstra').modal("show");
    });
});