$(document).ready(function () {
    $(".select2").select2();
    initSelect2Unit($("#id_unit"),'');
    var periodeMulai = $("#periode_mulai").val();
    var periodeSelesai = $("#periode_selesai").val();
    $(".rupiah").maskMoney({thousands:'.', decimal:',', allowZero:true, prefix:'Rp ', precision:0});
    $("#btn-tambah").click(function () {
        $("#modalFormRenstraAnggaran").modal("show");
    });

    $('#modalFormRenstraAnggaran').on('hidden.bs.modal', function (e) {
        $("#modalFormRenstraAnggaran form")[0].reset();
        $("#modalFormRenstraAnggaran form [name='id_detail_renstra']").val("");
        $('#modalFormRenstraAnggaran form [name="id_unit"]').val($("#id_unit").val());
        $('#modalFormRenstraAnggaran form [name="id_daerah"]').val($("#id_daerah").val());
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
            url: base_url + "/renstra/sasaran/saveanggaran",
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
                $("#modalFormRenstraAnggaran").modal("hide");
                dTable.ajax.reload();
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
        },{
            data: null,
            render: function (data, type, row) {
                var anggaran = null;
                row.anggaran.forEach(function (item, index){
                    if(item.tahun == tahun){
                        anggaran = item;
                    }
                });
                return anggaran && anggaran.sumber_dana ? anggaran.sumber_dana : "-";
            }
        });
    });
    var dTable = $('#tableMisi').DataTable({
        ajax: {
            url: base_url + "/renstra/sasaran/grid",
            type: "post",
            data: function (param) {
                return $.extend({}, param, {
                    "kategori":'SS',
                    "id_unit":$("#id_unit").val(), "id_daerah":$("#id_daerah").val(),
                    "with_parent":1,"with_periode":1,"with_ik":1,
                    "show_anggaran": "true"});
            }
        },
        autoWidth: false,
        scrollX:true,
        // responsive: true,
        columns: [
            {
                data: "urut",
                render: function (data, type, row) {
                    return row.urut +'.';
                }
            },
            {
                data: "uraian_parent"
            },
            {
                data: "uraian",
                orderable: false,
            },
        ].concat(columnAnggaran, [{
            data: null,
            render: function (data, type, row) {
                return "" +
                    (row.is_aktif_parent == '1' ? "<button class='btn btn-xs btn-icon btn-primary btn-edit-anggaran' data-toggle='tooltip' title='Edit Anggaran'><i class='fa fa-edit'></i></button>" : "");
            }
        }]),
        rowGroup: {
            dataSrc: [ 'uraian_parent']
        },
        columnDefs: [ {
            targets: [ 1],
            visible: false
        } ],
        "dom": '<"newtoolbar">frtip',
        drawCallback: function (settings) {
            //group row
            /* var api = this.api();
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
             });*/
            $("#tableMisi .btn-edit-anggaran").click(function () {
                var data = dTable.row( $(this).parents("tr") ).data();
                disableTargetKinerja(data);
                $('#modalFormRenstraAnggaran form [name="id_detail_renstra"]').val(data.id_detail_renstra);
                $('#modalFormRenstraAnggaran form [name="id_unit"]').val(data.id_unit);
                $('#modalFormRenstraAnggaran form [name="id_daerah"]').val(data.id_daerah);
                data.anggaran.forEach(function (item){
                    $('#modalFormRenstraAnggaran form [name="id_anggaran_renstra['+item.tahun+']"]').val(item.id_anggaran_renstra);
                    $('#modalFormRenstraAnggaran form [name="anggaran['+item.tahun+']"]').val(item.target_renstra);
                    $('#modalFormRenstraAnggaran form [name="sumber_dana['+item.tahun+']"]').val(item.sumber_dana);
                });
                $("#modalFormRenstraAnggaran form input[name^='anggaran']").maskMoney('mask');

                $('#modalFormRenstraAnggaran form .select2').trigger("change.select2");
                $("#modalFormRenstraAnggaran .modal-title").html("Edit Anggaran sasaran");
                $('#modalFormRenstraAnggaran').modal("show");
            });
            $("[data-toggle='tooltip']").tooltip();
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
        }
    } );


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

    function disableTargetKinerja(data){
        var periode_status_list = data.periode_status.split(",");
        periode_status_list.forEach(function (item) {
            var status = item.split("|");
            $('#modalFormRenstraAnggaran form [name="anggaran[' + status[0] + ']"]').prop("disabled", status[1]=='0');
            $('#modalFormRenstraAnggaran form [name="sumber_dana[' + status[0] + ']"]').prop("disabled", status[1]=='0');
        });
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