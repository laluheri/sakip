$(document).ready(function () {
    var periodeMulai = $("#periode_mulai").val();
    var periodeSelesai = $("#periode_selesai").val();
    var periodeCurrent = $("#periode_current").val();
    $('#modalFormRenstra').on('hidden.bs.modal', function (e) {
        $("#modalFormRenstra form")[0].reset();
        $("#modalFormRenstra form [name='id_detail_renstra']").val("");
        $("#modalFormRenstra .modal-title").html("Tambah Sasaran");
    });

    $('#modalFormRenstraKinerjaSemester').on('hidden.bs.modal', function (e) {
        $("#modalFormRenstraKinerjaSemester form")[0].reset();
        $("#modalFormRenstraKinerjaSemester form [name='id_detail_renstra']").val("");
        $("#modalFormRenstraKinerjaSemester form [name='id_parent']").val("");
        $("#modalFormRenstraKinerjaSemester form [name='id_semester']").val("");
        $("#modalFormRenstraKinerjaSemester .modal-title").html("Edit Target Perjanjian Kinerja");
    });

    $('#modalFormRenstra form').submit(function (e) {
        e.preventDefault();
        var formData = new FormData($('#modalFormRenstra form')[0]);
        $("#modalFormRenstra button").prop("disabled", true);
        $.ajax({
            url: base_url + "renstra/pk/sasaran/save",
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
            }
        })
    });
    $('#modalFormRenstraKinerjaSemester form').submit(function (e) {
        e.preventDefault();
        var formData = new FormData($('#modalFormRenstraKinerjaSemester form')[0]);
        $("#modalFormRenstraKinerjaSemester button").prop("disabled", true);
        $.ajax({
            url: base_url + "renstra/pk/sasaran/savetriwulan",
            type: "post",
            processData: false,
            contentType: false,
            data: formData,
            success: function (response) {
                if(response.type == 'success') {
                    $("#modalFormRenstraKinerjaSemester").modal("hide");
                    toastr.success('Berhasil', response.message, {showMethod: "slideDown", progressBar: "true"});
                    dTable[tahunAksi].ajax.reload();
                }else{
                    toastr.error('Terjadi Kegagalan', response.message, {showMethod: "slideDown", progressBar: "true"});
                }
            },
            complete: function () {
                $("#modalFormRenstraKinerjaSemester button").prop("disabled", false);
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
        var columnSemester = [];
        $("#tableMisi"+tahun+" .sasaran-semester th").each(function (){
            var id_semester = $(this).data("id_semester");
            columnSemester.push({
                data: null,
                width: "100px",
                class: "text-right",
                render: function (data, type, row){
                    var dataSemester = null;
                    if (row.semester) {
                        row.semester.forEach(function (item, index) {
                            if (item.id_semester == id_semester)
                                dataSemester = item;
                        });
                    }
                    return (dataSemester ? dataSemester.target_pk : "-") +
                        "<button class='btn btn-xs btn-pure btn-edit-target-semester' data-toggle='tooltip' title='Edit Indikator Kinerjaa Triwulan' data-id_semester='"+id_semester+"' type='button'><i class='icon wb-edit'></i></button>";
                }
            });
        });
        dTable[tahun] = $('#tableMisi'+tahun).DataTable({
            ajax: {
                url : base_url + "renstra/pk/sasaran/gridindikator",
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
                    class: "text-right"
                },
                {
                    data: "target_rkt",
                    width: "100px",
                    class: "text-right",
                    render: function (data, type, row){
                        return row.target_rkt ? (row.target_rkt + (parseFloat(row.target_renstra) > parseFloat(row.target_rkt) ? "<i class='fa fa-arrow-down text-danger'></i>" : (parseFloat(row.target_renstra) < parseFloat(row.target_rkt) ? "<i class='fa fa-arrow-up text-success'></i>" : ""))) : "-";
                    }
                },
            ].concat(columnSemester, [
                {
                    data: "target_pk",
                    width: "100px",
                    class: "text-right",
                    render: function (data, type, row){
                        var pembanding = row.target_rkt ? row.target_rkt : row.target_renstra;
                        return (row.target_pk ? (row.target_pk + (parseFloat(pembanding) > parseFloat(row.target_pk) ? "<i class='fa fa-arrow-down text-danger'></i>" : (parseFloat(pembanding) < parseFloat(row.target_pk) ? "<i class='fa fa-arrow-up text-success'></i>" : ""))) : "-") +
                            "<button class='btn btn-xs btn-pure btn-edit-renstra' data-toggle='tooltip' title='Edit Perjanjian Kerja Indikator Kinerja' type='button'><i class='icon wb-edit'></i></button>";
                    }
                }]),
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
                            '<th colspan="'+(columnSemester.length + 7)+'" style="vertical-align: middle;"><h5 class="m-0">Sasaran : <span style="font-weight: 600">'+group+'</span></h5></th>' +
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
        $('#modalFormRenstra form [name="id_kinerja_renstra"]').val(data.id_kinerja_renstra);
        $('#modalFormRenstra form [name="uraian"]').val(data.uraian);
        $('#modalFormRenstra form [name="target_renstra"]').val(data.target_renstra);
        $('#modalFormRenstra form [name="target_rkt"]').val(data.target_rkt);
        $('#modalFormRenstra form [name="target_pk"]').val(data.target_pk);

        $("#modalFormRenstra .modal-title").html("Edit Perjanjian Kinerja Target Indikator Kinerja" );
        $('#modalFormRenstra').modal("show");
    });
    $(document).on("click", ".btn-edit-target-semester", function (){
        var tahun = $(this).parents(".tab-pane").data('tahun');
        var id_semester = $(this).data("id_semester");
        tahunAksi = tahun;
        var data = dTable[tahun].row( $(this).parents("tr") ).data();
        var dataSemester = null;
        if (data.semester) {
            data.semester.forEach(function (item, index) {
                if (item.id_semester == id_semester)
                    dataSemester = item;
            });
        }

        $('#modalFormRenstraKinerjaSemester form [name="id_detail_renstra"]').val(data.id_detail_renstra);
        $('#modalFormRenstraKinerjaSemester form [name="id_kinerja_renstra"]').val(dataSemester ? dataSemester.id_kinerja_renstra : "");
        $('#modalFormRenstraKinerjaSemester form [name="id_parent"]').val(data.id_kinerja_renstra);
        $('#modalFormRenstraKinerjaSemester form [name="tahun"]').val(tahun);
        $('#modalFormRenstraKinerjaSemester form [name="id_semester"]').val(id_semester);
        $('#modalFormRenstraKinerjaSemester form [name="uraian"]').val(data.uraian);
        $('#modalFormRenstraKinerjaSemester form [name="target_renstra"]').val(data.target_renstra);
        $('#modalFormRenstraKinerjaSemester form [name="target_rkt"]').val(data.target_rkt);
        $('#modalFormRenstraKinerjaSemester form [name="target_pk"]').val(dataSemester ? dataSemester.target_pk : "");

        $("#modalFormRenstraKinerjaSemester .def-tw").html("Triwulan - " + id_semester);
        $("#modalFormRenstraKinerjaSemester .modal-title").html("Edit Indikator Triwulan - " + id_semester);
        $('#modalFormRenstraKinerjaSemester').modal("show");
    });
    //endregion
});