$(document).ready(function () {
    $('.select2').each(function () {
        var dropdownParent = $(this).parents(".modal-content");
        if ($(this).parents(".modal-content").length > 0) {
            $(this).select2({dropdownParent: dropdownParent});
        } else {
            $(this).select2();
        }
    });

    $("#formFilter [name='id_renstra'], #formFilter [name='id_unit']").change(function (){
        initTree($("#formFilter [name='id_renstra']").val(), $("#formFilter [name='id_unit']").val());
    });

    setTimeout(function (){
        $("#formFilter [name='id_renstra']").change();
    }, 500);

    var chart;
    function initTree(id_renstra, id_unit){
        d3.json(base_url + '/sakip/laporan/tree_cascading?id_renstra='+id_renstra+"&id_unit="+id_unit)
            .then(function (dataFlattened) {
                index = 0;
                compact = 1;

                var skipidParent = [];
                for(var i=0; i<dataFlattened.length; i++){
                    if(dataFlattened[i].id_parent != '0') {
                        var is_exist = false;
                        for (var j = 0; j < dataFlattened.length; j++) {
                            if (dataFlattened[j].id_detail_renstra == dataFlattened[i].id_parent) {
                                is_exist = true;
                                break;
                            }
                        }
                        if(!is_exist || skipidParent.indexOf(dataFlattened[i].id_parent) >= 0){
                            skipidParent.push(dataFlattened[i].id_parent);
                            skipidParent.push(dataFlattened[i].id_detail_renstra);
                        }
                    }
                }

                var dataFlattenedClean = [];
                for(var i=0; i<dataFlattened.length; i++){
                    if(dataFlattened[i].id_parent != '0' && skipidParent.indexOf(dataFlattened[i].id_parent) !== -1){
                        continue;
                    }
                    dataFlattenedClean.push(dataFlattened[i]);
                }
                dataFlattened = dataFlattenedClean;

                dataFlattened.forEach(function (d, index){
                    dataFlattened[index].id = d.id_detail_renstra;
                    dataFlattened[index].parentId = (d.id_parent == "0" ? null : (
                        (d.kategori == 'TJ' && d.id_rpjmd && $("#formFilter [name='id_unit']").val()=='P010') ? d.id_rpjmd : d.id_parent));
                    dataFlattened[index].name = d.uraian;
                    return d;
                });

                $("#div-sakip").empty();
                if(dataFlattened.length > 0){
                chart = new d3.OrgChart()
                    .container('#div-sakip')
                    .data(dataFlattened)
                    .initialZoom(0.7)
                    .nodeWidth((d) => 300)
                    .nodeHeight((d) => 175)
                    .childrenMargin((d) => 40)
                    .compactMarginBetween((d) => 15)
                    .compactMarginPair((d) => 80)
                    .layout("top")
                    .compact(false)
                    .buttonContent(({ node, state }) => {
                        return `<div style="color:#222;border-radius:5px;padding:3px;font-size:14px;margin:auto auto;background-color:#EEE;border: 1px solid #CCC"> <span style="font-size:9px">${
                            node.children
                                ? `<i class="fa fa-angle-up"></i>`
                                : `<i class="fa fa-angle-down"></i>`
                        }</span> ${node.data._directSubordinates}  </div>`;
                    })
                    .nodeContent(function (d, i, arr, state) {
                        return `<div style="background-color:transparent;margin-left:1px;height:${d.height}px;border-radius:2px;overflow:visible">
                            <div style="height:${d.height}px;padding-top:0px;background-color:white;border:1px solid lightgray;">
                                <div style="background-color:${renstrakategoriColor(d.data.kategori)};height:10px;width:${d.width - 2}px;border-radius:1px"></div>
                
                                <div style="padding:20px; text-align:center">
                                   <div style="line-height: 1.5">${d.data.id_unit != id_unit ? d.data.unit : ""}</div>
                                   <div style="color:#111672;font-size:16px;font-weight:bold"> ${d.data.uraian} </div>
                                   <div style="color:#404040;font-size:16px;margin-top:4px"> ${d.data.uraian_kategori}${d.data.kategori != 'VS' ? " - " + (d.data.kode_urut + "." + d.data.urut):""} </div>
                                </div>
                                
                            </div>     
                        </div>`;
                    })
                    .onNodeClick(function (d){
                        $(".indikator-container").html("");

                        chart.clearHighlighting();
                        chart.setCentered(d).setUpToTheRootHighlighted(d).render();

                        var data =  chart.data().find(function (item) {return item.id === d});
                        $.ajax({
                            url: base_url + "/sakip/laporan/indikator_cascading",
                            data: $.param({
                                id_parent: data.id,
                                id_unit:data.id_unit,
                                id_renstra:data.id_renstra
                            }),
                            type: "post",
                            success: function (response){
                                var datum = {};
                                var tahun = [];
                                var semester = [];
                                response.forEach(function (item){
                                    if(datum[item.id_detail_renstra] == null) {
                                        datum[item.id_detail_renstra] = {
                                            uraian: item.uraian,
                                            satuan: (item.satuan ? item.satuan : "-")
                                        };
                                    }

                                    if(item.id_semester){
                                        datum[item.id_detail_renstra][item.tahun + '-' + item.id_semester] = item.target_renstra;
                                        if(semester.indexOf(item.id_semester) < 0){
                                            semester.push(item.id_semester);
                                        }
                                    }
                                    else {
                                        datum[item.id_detail_renstra][item.tahun] = item.target_renstra;
                                        if(tahun.indexOf(item.tahun) < 0){
                                            tahun.push(item.tahun);
                                        }
                                    }
                                });

                                var tahunTemplate = "";
                                var bodyTemplate = "";
                                tahun.forEach(function (item){ tahunTemplate += "<th>"+item+"</th>"; });
                                for (var key in datum) {
                                    var item = datum[key];
                                    bodyTemplate += "<tr>" +
                                        "<td style='width: 30%; white-space: break-spaces;'>"+item.uraian+"</td>" +
                                        "<td>"+item.satuan+"</td>";
                                    tahun.forEach(function (itemTahun){ bodyTemplate += "<td>"+(item[itemTahun] ? item[itemTahun] : "-")+"</td>"; });
                                    bodyTemplate += "</tr>";
                                }

                                if(bodyTemplate) {
                                    $(".indikator-container").html("<table class='table table-sm table-striped' style='margin: 0px;'>" +
                                        "<thead>" +
                                        "<tr>" +
                                        "<th rowspan='2' style='vertical-align: middle; width: 30%;'>Indikator</th>" +
                                        "<th rowspan='2' style='vertical-align: middle'>Satuan</th>" +
                                        "<th colspan='" + tahun.length + "' style='text-align: center;'>Target</th>" +
                                        "</tr>" +
                                        "<tr>" + tahunTemplate + "</tr>" +
                                        "</thead>" +
                                        "<tbody>" + bodyTemplate + "</tbody>" +
                                        "</table>");
                                }
                            }
                        });
                    })
                    .render().fit();
                }else{
                    $("#div-sakip").html("<div style='height: 500px;'><center style='padding-top: 230px;' class='text-muted'>Tidak ada data</center></div>");
                }
                // chart.getChartState().svg.on("wheel.zoom", null);
            });
    }

    $(".btn-expand").click(function (){
        if(chart){
            chart.expandAll().fit();
        }
    });
    $(".btn-collapse").click(function (){
        if(chart){
            chart.collapseAll().fit();
        }
    });
    var index = 0;
    var compact = 1;
    $(".btn-compact").click(function (){
        if(chart){
            chart.compact(!!(compact++%2)).render().fit();
        }
    })
    $(".btn-swap").click(function (){
        if(chart){
            chart.layout(["right","bottom","top","left"][index++%4]).render().fit();
        }
    });
    $(".btn-export-image").click(function (){
        if(chart){
            chart.exportImg({full:true})
        }
    });
    function renstrakategoriColor(kategori){
        switch (kategori){
            case 'VS': return "#e33ac1";
            case 'MS': return "#e33a9f";
            case 'TJ': return "#e33a61";
            case 'IT': return "#c4284c";

            case 'SS': return "#3a56e3";
            case 'IK': return "#1e33a1";

            case 'PR': return "#1ea166";
            case 'IP': return "#138c55";

            case 'KG': return "#0f9fa4";
            case 'IG': return "#0c7579";

            case 'SK': return "#9fa40f";
            case 'IS': return "#848810";
        }
    }
});
