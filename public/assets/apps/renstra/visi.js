$(document).ready(function (){
    $(".select2").select2();
    initSelect2Unit($("#id_unit"),'');
    $('.summernote').summernote({
        dialogsInBody: true,
        height: 100
    });
    $('#modalFormRenstra').on('hidden.bs.modal', function (e) {
        $("#modalFormRenstra form")[0].reset();
        $("#modalFormRenstra form [name='id_renstra']").val("");
        $('#modalFormRenstra form [name="id_unit"]').val($("#id_unit").val());
        $('[name="id_daerah"]').val($("#id_daerah").val());
        $('.summernote[name="visi"]').summernote('code', '');
        $("#modalFormRenstra .modal-title").html("<h5 class='m-0'>Tambah Visi dan Periode Baru</h5>" +
            "<h4 class='m-0'>" + $("#unit").val() + "</h4>" );
    });
    $("#btn-tambah").click(function () {
        $("#modalFormRenstra").modal("show");
    });
    $('#modalFormRenstra form').submit(function (e) {
        e.preventDefault();
        var formData = new FormData($('#modalFormRenstra form')[0]);
        $("#modalFormRenstra button").prop("disabled", true);
        $.ajax({
            url: base_url + "/renstra/visi/save",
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

    var dTable = $('#tableVisi').DataTable({
        ajax: {
            url : base_url + "/renstra/visi/grid",
            type: "post",
            data: function (param) {
                return $.extend( {}, param, {
                    "kategori":"VS","id_unit":$("#id_unit").val(), "id_daerah":$("#id_daerah").val()
                });
            }
        },
        autoWidth: true,
        width:'100%',
        responsive: true,
        columns: [
            {
                data: "unit"
            },
            {
                data: "periode_mulai",
            },
            {
                data: "periode_selesai"
            },

            {
                data:"status",
                render: function (data, type, row){
                    var label = row.uraian;
                    if(row.is_aktif_renstra === "1") label += " <span class='badge badge-info '>Aktif</span>";
                    else if(row.is_aktif_renstra === "0") label += " <span class='badge badge-warning'>Non</span>";

                    return label;
                }
            },
            {
                data: null,
                render: function (data, type, row) {
                    return "" +
                        "<button class='btn btn-edit-renstra' data-toggle='tooltip' title='Edit Renstra Periode "+ row.periode_mulai+ "-" + row.periode_selesai +"'><i class='fa fa-pencil-square-o'></i> </button> ";
                       /* ( row.is_aktif_renstra === "1" ? " <a class='btn btn-danger' href='"+base_url+"/renstra/misi' data-toggle='tooltip' title='Misi Periode "+ row.periode_mulai+ "-" + row.periode_selesai +"'>+ Misi</a>" : "");*/
                }
            }
        ],
        "dom": '<"newtoolbar">frtip',
        drawCallback: function (settings) {
            $("[data-toggle='tooltip']").tooltip();
            $("#tableVisi .btn-edit-renstra").click(function () {
                var data = dTable.row( $(this).parents("tr") ).data();

                $('#modalFormRenstra form [name="id_renstra"]').val(data.id_renstra);
                $('#modalFormRenstra form [name="id_unit"]').val(data.id_unit);
                $('[name="id_daerah"]').val(data.id_daerah);
                $('#modalFormRenstra form [name="is_aktif"]').prop("checked", data.is_aktif_renstra == '1');
                $('#modalFormRenstra form [name="periode_mulai"]').val(data.periode_mulai);
                $('#modalFormRenstra form [name="periode_selesai"]').val(data.periode_selesai);
                $('#modalFormRenstra form .summernote[name="visi"]').summernote('code', data.uraian);

                $("#modalFormRenstra .modal-title").html("<h5 class='m-0'>Edit Rencana Strategis Periode " + data.periode_mulai + " - " + data.periode_selesai+ "</h5>" +
                    "<h4 class='m-0'>" + data.unit + "</h4>" );
                $('#modalFormRenstra').modal("show");
            });
        }
    });

    $('#demo-custom-toolbar').appendTo($("div.newtoolbar"));
    $('#tableVisi').on( 'click', 'tr', function () {
        if ( $(this).hasClass('selected') ) {
            $(this).removeClass('selected');
        }
        else {
            dTable.$('tr.selected').removeClass('selected');
            $(this).addClass('selected');

            var data = dTable.row($(this)).data();
            //console.log(data);
            $('#modalFormRenstra form [name="id_renstra"]').val(data.id_renstra);
            $('#modalFormRenstra form [name="id_unit"]').val(data.id_unit);
            $('[name="id_daerah"]').val(data.id_daerah);
            $('#modalFormRenstra form [name="is_aktif"]').prop("checked", data.is_aktif_renstra == '1');
            $('#modalFormRenstra form [name="periode_mulai"]').val(data.periode_mulai);
            $('#modalFormRenstra form [name="periode_selesai"]').val(data.periode_selesai);
            $('#modalFormRenstra form .summernote[name="visi"]').summernote('code', data.uraian);

            $("#modalFormRenstra .modal-title").html("<h5 class='m-0'>Edit Rencana Strategis Periode " + data.periode_mulai + " - " + data.periode_selesai+ "</h5>" +
                "<h4 class='m-0'>" + data.unit + "</h4>" );
            $('#modalFormRenstra').modal("show");
        }
    } );
    $("#id_unit").on('change',function(){
        $('[name="id_unit"]').val($("#id_unit").val());
        $('[name="id_daerah"]').val($("#id_daerah").val());
        dTable.ajax.reload();
    });
    $("#id_daerah").on('change',function(){
        $('[name="id_unit"]').val($("#id_unit").val());
        $('[name="id_daerah"]').val($("#id_daerah").val());
        dTable.ajax.reload();
    })
});