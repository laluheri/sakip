$(document).ready(function () {
    $(".select2").select2();
    initSelect2Unit($("#id_unit"),'');

    $('#modalFormRenstra').on('hidden.bs.modal', function (e) {
        $("#modalFormRenstra form")[0].reset();
        console.log($("#id_unit").val());
        $("#modalFormRenstra form [name='id_detail_renstra']").val("");
        $('#modalFormRenstra form [name="id_unit"]').val($("#id_unit").val());
        $('#modalFormRenstra form [name="id_daerah"]').val($("#id_daerah").val());
        $("#modalFormRenstra .modal-title").html("Tambah Misi");
    });
    $("#btn-tambah").click(function () {
        $("#modalFormRenstra").modal("show");
    });
    $('#modalFormRenstra form').submit(function (e) {
        e.preventDefault();
        var formData = new FormData($('#modalFormRenstra form')[0]);
        $("#modalFormRenstra button").prop("disabled", true);
        $.ajax({
            url: base_url + "/renstra/misi/save",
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
                dTable.ajax.reload();
            },
            complete: function () {
                $("#modalFormRenstra button").prop("disabled", false);
            }
        })
    });
    var groupColumn = 1;
    var dTable = $('#tableMisi').DataTable({
        ajax: {
            url : base_url + "/renstra/misi/grid",
            type: "post",
            data: function (param) {
                return $.extend( {}, param, {"kategori":"MS",
                    "id_unit":$("#id_unit").val(), "id_daerah":$("#id_daerah").val(),
                    "with_parent":1,"with_periode":1});
            }
        },
        "columnDefs": [
            { "visible": false, "targets": groupColumn }
        ],
        autoWidth: true,
        width:'100%',
         responsive: true,
        columns: [
            {
                data: "urut",
                render: function (data, type, row){
                    return row.urut +'.';
                }
            },
            {
                data: "uraian_parent",
                orderable: false
            },
            {
                data:"status",
                render: function (data, type, row){
                    var periode_status_list = row.periode_status.split(",");
                    var tahun = "";
                    periode_status_list.forEach(function (item) {
                        var status = item.split("|");
                        if(status[1]==1) tahun +=  '<span class="label label-primary">'+status[0]+'</span> ';
                    });
                    return tahun;
                }
            },
            {
                data:"status",
                render: function (data, type, row){
                    var label = row.uraian;
                    /*if(row.is_aktif_renstra === "1") label += " <span class='badge badge-info '>Aktif</span>";
                    else if(row.is_aktif_renstra === "0") label += " <span class='badge badge-warning'>Non</span>";
                    */
                    return label;
                }
            },
            {
                data: null,
                render: function (data, type, row) {
                    return "" +
                        "<button class='btn btn-edit-renstra' data-toggle='tooltip' title='Edit Misi'><i class='fa fa-pencil-square-o'></i> </button> ";
                    /* ( row.is_aktif_renstra === "1" ? " <a class='btn btn-danger' href='"+base_url+"/renstra/misi' data-toggle='tooltip' title='Misi Periode "+ row.periode_mulai+ "-" + row.periode_selesai +"'>+ Misi</a>" : "");*/
                }
            }
        ],
        "dom": '<"newtoolbar">frtip',
        drawCallback: function (settings) {
            var api = this.api();
            var rows = api.rows( {page:'current'} ).nodes();
            var last=null;

            api.column(groupColumn, {page:'current'} ).data().each( function ( group, i ) {
                if ( last !== group ) {
                    $(rows).eq( i ).before(
                        '<tr class="group"><td colspan="5"><b>Visi:</b> '+group+'</td></tr>'
                    );
                    last = group;
                }
            } );

            $("[data-toggle='tooltip']").tooltip();
            $("#tableMisi .btn-edit-renstra").click(function () {
                var data = dTable.row( $(this).parents("tr") ).data();

                $('#modalFormRenstra form [name="id_detail_renstra"]').val(data.id_detail_renstra);
                $('#modalFormRenstra form [name="id_renstra"]').val(data.id_renstra);
                $('#modalFormRenstra form [name="id_unit"]').val(data.id_unit)
                $('#modalFormRenstra form [name="id_daerah"]').val(data.id_daerah);
                $('#modalFormRenstra form [name="is_aktif"]').prop("checked", data.is_aktif == '1');
                $('#modalFormRenstra form [name="urut"]').val(data.urut);
                $('#modalFormRenstra form [name="misi"]').val(data.uraian);

                if(data.periode_status) {
                    var periode_status_list = data.periode_status.split(",");

                    periode_status_list.forEach(function (item) {
                        var status = item.split("|");
                        $("[name='is_aktif_periode[" + status[0] + "]']").prop("checked", status[1] == '1');
                    });
                }
                $("#modalFormRenstra .modal-title").html("Edit Misi" );
                $('#modalFormRenstra').modal("show");
            });
        }
    });

    $('#demo-custom-toolbar').appendTo($("div.newtoolbar"));
    $('#tableMisi').on( 'click', 'tr', function () {
        if ( $(this).hasClass('selected') ) {
            $(this).removeClass('selected');
        }
        else {
            dTable.$('tr.selected').removeClass('selected');
            $(this).addClass('selected');

            var data = dTable.row($(this)).data();
            $('#modalFormRenstra form [name="id_detail_renstra"]').val(data.id_detail_renstra);
            $('#modalFormRenstra form [name="id_renstra"]').val(data.id_renstra);
            $('#modalFormRenstra form [name="id_unit"]').val(data.id_unit)
            $('#modalFormRenstra form [name="id_daerah"]').val(data.id_daerah);
            $('#modalFormRenstra form [name="is_aktif"]').prop("checked", data.is_aktif == '1');
            $('#modalFormRenstra form [name="urut"]').val(data.urut);
            $('#modalFormRenstra form [name="misi"]').val(data.uraian);
            if(data.periode_status) {
                var periode_status_list = data.periode_status.split(",");

                periode_status_list.forEach(function (item) {
                    var status = item.split("|");
                    $("[name='is_aktif_periode[" + status[0] + "]']").prop("checked", status[1] == '1');
                });
            }
            $("#modalFormRenstra .modal-title").html("Edit Misi" );
            $('#modalFormRenstra').modal("show");
        }
    } );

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
        dTable.ajax.reload();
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
        dTable.ajax.reload();
    })
});