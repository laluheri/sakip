$(document).ready(function () {
    // $("#unitKerja").treetable({ expandable: true });
    $(".select2").select2();
    initSelect2Unit($("#id_unit"),'');

    $("#filter_tahun").change(function () {
        location.replace(base_url + "renstra/laporan/renstra/" + $(this).val());
    });

    var tableMisiGroupColumn = 1;
    var dTable = $('#tableMisi').DataTable({
        ajax: {
            url : base_url + "renstra/sasaran/grid",
            type: "post",
            data: function (param) {
                return $.extend( {}, param, {"_":""});
            }
        },
        autoWidth: false,
        // responsive: true,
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
                    var indikator = "";
                    if(row.indikator && row.indikator.length > 0) {
                        indikator += "Indikator Kinerja dan Target : ";
                        indikator += "<table class='table table-condensed table-bordered'>";
                        var headerTahun = "";
                        for(var i=periodeMulai; i<= periodeSelesai; i++){
                            headerTahun += "<th style='width: 80px;' class='text-center'>"+i+"</th>";
                        }
                        indikator += "<tr>" +
                            "<th style='width: 60px;' class='text-center'>No</th>" +
                            "<th>Indikator</th>" +
                            "<th style='width: 100px;' class='text-center'>Satuan</th>" +
                            "<th style='width: 80px;' class='text-center'>IKU</th>" +
                            "<th style='width: 80px;' class='text-center'>PK</th>" +
                            headerTahun +
                            "<th style='width: 80px;' class='text-center'></th>" +
                            "</tr>";
                        row.indikator.forEach(function (item, index) {
                            var target = "";
                            for(var i=periodeMulai; i<= periodeSelesai; i++){
                                var kinerja = null;
                                if(item.kinerja) {
                                    item.kinerja.forEach(function (itemKinerja) {
                                        if (itemKinerja.tahun == i) kinerja = itemKinerja;
                                    });
                                }
                                if(kinerja == null) target += "<td class='text-center'>-</td>";
                                if(kinerja != null) target += "<td class='text-center'>"+kinerja.target_renstra+"</td>";
                            }
                            indikator += "<tr>" +
                                "<td style='width: 60px;' class='text-center'>" + item.urut + "</td>" +
                                "<td>" +
                                item.uraian +
                                ( item.cara_pengukuran ? "<pre><a class='btn btn-block btn-pure btn-xs pl-0 text-left' data-toggle='collapse' href='#"+item.id_detail_renstra+"' aria-expanded='false'>Cara Pengukuran : </i></a>" +
                                    "<div class='collapse show' id='"+item.id_detail_renstra+"'>" + item.cara_pengukuran + "</div></pre>" : "" ) +
                                "</td>" +
                                "<td style='width: 100px;' class='text-center'>" + item.satuan + "</td>" +
                                "<td style='width: 80px;' class='text-center'>" + (item.is_iku == '1' ? "<span class='badge badge-primary'>IKU</span>" : "<span class='badge badge-default' style='text-decoration: line-through;'>IKU</span>") + "</td>" +
                                "<td style='width: 80px;' class='text-center'>" + (item.is_pk == '1' ? "<span class='badge badge-primary'>PK</span>" : "<span class='badge badge-default' style='text-decoration: line-through;'>PK</span>") + "</td>" +
                                target+
                                "<td style='width: 80px;' class='text-center'>" +
                                "<button class='btn btn-xs btn-pure btn-success btn-edit-indikator' data-index='"+index+"' data-toggle='tooltip' title='Edit Indikator'><i class='icon wb-edit'></i></button>"+
                                "<button class='btn btn-xs btn-pure btn-danger btn-delete-indikator' data-index='"+index+"' data-toggle='tooltip' title='Delete Indikator'><i class='icon wb-close'></i></button>"+
                                "</td>" +
                                "</tr>";
                        });
                        indikator += "</table>";
                    }
                    return "<h5>"+row.uraian+ "</h5>" + indikator;
                }
            },
            {
                data: null,
                width: "80px",
                class:'text-center',
                render: function (data, type, row) {
                    return "" +
                        (row.is_aktif_parent == '1' ? "<button class='btn btn-xs btn-pure btn-success btn-edit-renstra' data-toggle='tooltip' title='Edit Sasaran'><i class='icon wb-edit'></i></button>" : "")+
                        "<button class='btn btn-xs btn-pure btn-info btn-tambah-indikator' data-toggle='tooltip' title='Tambah Indikator'><i class='icon wb-dashboard'></i></button>";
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
                    var data = dTable.row( $(rows).eq( i ) ).data();
                    $(rows).eq( i ).before(
                        '<tr class="group '+(data.is_aktif_parent == '1' ? 'bg-green-100' : "bg-grey-100")+'" style="border-top: 3px solid #000!important;">' +
                        '<th colspan="2" style="vertical-align: middle;"><h5 class="m-0">Tujuan : <span style="font-weight: 600">'+group+'</span></h5></th>' +
                        (data.is_aktif_parent == '1' ?"<td class='text-center'><button class='btn btn-xs btn-floating btn-link btn-tambah-renstra' data-id_parent='"+data.id_parent+"' data-toggle='tooltip' title='Tambah Sasaran'><i class='icon wb-plus'></i></button></td>" : "<td></td>") +
                        '</tr>'
                    );
                    last = group;
                }
            });

            //endregion
            $("[data-toggle='tooltip']").tooltip();
        }
    });
});