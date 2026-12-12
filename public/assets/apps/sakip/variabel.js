$(document).ready(function () {
    $("select.select2").each(function (){
        var container = $(this).parents(".modal-content");
        if(container.length > 0){
            $(this).select2({
                dropdownParent: container
            });
        }else{
            $(this).select2();
        }
    });
    $('[name="filter_tahun"], [name="filter_unit"]').change(function (){
        tabelVariabel.ajax.reload();
    });
    var tabelVariabel = $("#tableVariabel").DataTable({
        ajax: {
            url: base_url + "/sakip/progress/grid_variabel",
            type: "post",
            data: function (d) {
                return $.extend( {}, d, {
                    tahun: $('[name="filter_tahun"]').val(),
                    id_unit: $('[name="filter_unit"]').val(),
                });
            }
        },
        dom: "<'row'<'col-sm-6'l><'col-sm-6'f>>" +
            "<'row'<'col-sm-12'<'table-responsive'tr>>>" +
            "<'row'<'col-sm-5'i><'col-sm-7'p>>",
        columns: [
            {
                data: null,
                class: "number",
                width: '80px',
                render: function (data, type, row) {
                    return "-";
                }
            },
            { data: 'variabel', render: function (data, type, row) {
                return "<a href='javascript:void(0)' class=\'btn-edit-variabel text-black\' style='border-bottom: 1px dashed #333;'>"+data+"</a>"
            } },
            { data: 'program', visible: false },
            { data: 'satuan' },
            { data: 'unit', visible: false },
            { data: 'target_tahun' },
            { data: 'realisasi_tahun', render: function (data, type, row) {
                return "<a href='javascript:void(0)' class=\'btn-edit-target-realisasi text-black\' data-semester='' style='border-bottom: 1px dashed #333;'>"+(data==null ? 0 : data)+"</a>"
            } },
            { data: 'target_tw1' },
            { data: 'realisasi_tw1', render: function (data, type, row) {
                    return "<a href='javascript:void(0)' class=\'btn-edit-target-realisasi text-black\' data-semester='1' style='border-bottom: 1px dashed #333;'>"+(data==null ? 0 : data)+"</a>"
                } },
            { data: 'target_tw2' },
            { data: 'realisasi_tw2', render: function (data, type, row) {
                    return "<a href='javascript:void(0)' class=\'btn-edit-target-realisasi text-black\' data-semester='2' style='border-bottom: 1px dashed #333;'>"+(data==null ? 0 : data)+"</a>"
                } },
            { data: 'target_tw3' },
            { data: 'realisasi_tw3', render: function (data, type, row) {
                    return "<a href='javascript:void(0)' class=\'btn-edit-target-realisasi text-black\' data-semester='3' style='border-bottom: 1px dashed #333;'>"+(data==null ? 0 : data)+"</a>"
                } },
            { data: 'target_tw4' },
            { data: 'realisasi_tw4', render: function (data, type, row) {
                    return "<a href='javascript:void(0)' class=\'btn-edit-target-realisasi text-black\' data-semester='4' style='border-bottom: 1px dashed #333;'>"+(data==null ? 0 : data)+"</a>"
                } },
        ],
        columnDefs: [
            {
                target: [2,4],
                visible: false,
                searchable: false,
            },
        ],
        order: [[4, "desc"]],
        rowGroup: {
            dataSrc: ['unit', 'program']
        }
    });
    tabelVariabel.on( 'order.dt search.dt', function () {
        tabelVariabel.column(0, {search:'applied', order:'applied'}).nodes().each( function (cell, i) {
            cell.innerHTML = i+1;
        });
    }).draw();

    //variabel
    $("#btn-tambah").click(function (){
        $("#modalFormRenstraVariabel .lbl-judul").text("Tambah Variabel");
        $("#modalFormRenstraVariabel").modal("show");
    })
    $(document).on('click', '#tableVariabel .btn-edit-variabel', function () {
        var tr = $(this).parents("tr").hasClass("child") ? $(this).parents("tr").prev(): $(this).parents("tr");
        var data = tabelVariabel.row( tr ).data();

        $("#modalFormRenstraVariabel .lbl-judul").text("Update Variabel");
        $("#modalFormRenstraVariabel input, #modalFormRenstraVariabel select").each(function (){
           var name = $(this).attr("name");
           if(name in data) {
               $(this).val(data[name]);
           }
        });
        $("#modalFormRenstraVariabel select.select2").trigger("change.select2");
        $("#modalFormRenstraVariabel").modal("show");
    });
    $("#modalFormRenstraVariabel").on('hidden.bs.modal', function (e) {
        $("#modalFormRenstraVariabel form")[0].reset();
        $("#modalFormRenstraVariabel [name='id_variabel']").val("");
        $("#modalFormRenstraVariabel select.select2").trigger("change.select2");
    });
    $("#modalFormRenstraVariabel form").submit(function (e){
        e.preventDefault();
        var button = $(this).find("button");
        button.prop("disabled",true);
        $.ajax({
            url: base_url + "/sakip/progress/save_variabel",
            type: "post",
            data: $("#modalFormRenstraVariabel form").serialize(),
            success: function (response){
                $("#modalFormRenstraVariabel").modal("hide");
                tabelVariabel.ajax.reload();
            },
            complete: function (){
                button.prop("disabled",false);
            }
        })
    });

    //target-realisasi
    $(document).on('click', '#tableVariabel a.btn-edit-target-realisasi', function () {
        var tr = $(this).parents("tr").hasClass("child") ? $(this).parents("tr").prev(): $(this).parents("tr");
        var data = tabelVariabel.row( tr ).data();
        var semester = $(this).data("semester");

        $("#modalFormRenstraTarget .lbl-judul").text("Target dan Realisasi Variabel Tahun " +
            $('[name="filter_tahun"]').val() + (semester ? " TW-" + semester : ""));
        $("#modalFormRenstraTarget input[name='tahun']").val($('[name="filter_tahun"]').val());
        $("#modalFormRenstraTarget input[name='id_semester']").val(semester);
        $("#modalFormRenstraTarget input[name='id_variabel']").val(data.id_variabel);
        $("#modalFormRenstraTarget input").each(function (){
            var name = $(this).attr("name");
            var suffix = semester ? "tw"+semester : "tahun";
            name = name + "_" + suffix;
            if(name in data) {
                $(this).val(data[name]);
            }
        });
        $("#modalFormRenstraTarget").modal("show");
    });
    $("#modalFormRenstraTarget").on('hidden.bs.modal', function (e) {
        $("#modalFormRenstraTarget form")[0].reset();
        $("#modalFormRenstraTarget input[type='hidden']").each(function (){
            $(this).val("");
        });
    });
    $("#modalFormRenstraTarget form").submit(function (e){
        e.preventDefault();
        var button = $(this).find("button");
        button.prop("disabled",true);
        $.ajax({
            url: base_url + "/sakip/progress/save_variabel_target",
            type: "post",
            data: $("#modalFormRenstraTarget form").serialize(),
            success: function (response){
                $("#modalFormRenstraTarget").modal("hide");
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
                tabelVariabel.ajax.reload();
            },
            complete: function (){
                button.prop("disabled",false);
            }
        })
    });
});