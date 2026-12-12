$(document).ready(function () {
    $('.select2').select2();
    initSelect2Unit($("#id_unit"),'');

    var semester = JSON.parse($("#semester").text());
    $("#semester").remove();
    $("#formFilter [name='id_unit']").change(function (){
        $("#formFilter [name='id_daerah']").val(null).trigger("change.select2");
        if($(this).find("option[value='"+$(this).val()+"']").text().trim().toLowerCase() == "kecamatan"){
            $("#formFilter [name='id_daerah']").parents(".form-group").slideDown('fast');
        }else{
            $("#formFilter [name='id_daerah']").parents(".form-group").hide();
            fetchLaporan();
        }
    });
    $("#formFilter [name='tahun']").change(function (){
        fetchLaporan();
    });
    $("#formFilter [name='id_daerah']").change(function (){
        fetchLaporan();
    });

    fetchLaporan();
    function fetchLaporan (){
        $("body").loading('start');
        var formData = new FormData($('#formFilter')[0]);
        $.ajax({
            url : base_url + "/renstra/laporan/getlaporan",
            type: 'post',
            processData: false,
            contentType: false,
            data: formData,
            success: function (data) {
                $("body").loading('stop');
                var template = "";
                template += templateIk(data.indikator_tujuan,'Tujuan');
                template += templateIk(data.indikator_kinerja,'Sasaran');
                template += templateProgram(data.program);
                $("#reportContainer").html(template);
            }
        })
    }

    var bg_semester = ['bg-amber-100', 'bg-teal-100', 'bg-light-blue-100', 'bg-green-100'];
    var bg_semester_group = ['bg-amber-200', 'bg-teal-200', 'bg-light-blue-200', 'bg-green-200'];

    function templateIk(indikator_kinerja,label=null){
        var template = "<div class='table-responsive'><table class='table table-bordered table-striped'>";
        template += "<thead>" +
            "<tr>" +
            "<th rowspan='2' class='text-center' style='vertical-align: middle'>No</th>" +
            "<th rowspan='2' class='text-center' style='vertical-align: middle'>"+label+"</th>" +
            "<th rowspan='2' class='text-center' style='vertical-align: middle'>Indikator "+label+"</th>";
        semester.forEach(function (item, indexSemester){
            template += "<th colspan='3' class='text-center "+bg_semester[indexSemester]+"'>"+item.semester+"</th>";
        });
        template += "</tr>"+"<tr>";
        semester.forEach(function (item, indexSemester){
            template += "<th class='text-center "+bg_semester[indexSemester]+"'>Target</th>";
            template += "<th class='text-center "+bg_semester[indexSemester]+"'>Realisasi</th>";
            template += "<th class='text-center "+bg_semester[indexSemester]+"'>Capaian</th>";
        });
        template += "</tr>" +
            "</thead><tbody>";

        var jmlCapaian = {};
        if(indikator_kinerja) {
            indikator_kinerja.forEach(function (item) {
                template += "<tr>" +
                    "<td class='text-center'>" + item.urut + "</td>" +
                    "<td>" + item.uraian_parent + "</td>" +
                    "<td>" + item.uraian + "</td>";
                semester.forEach(function (itemSemester, indexSemester) {
                    if (!jmlCapaian[itemSemester.id_semester])
                        jmlCapaian[itemSemester.id_semester] = 0;
                    var target ='-';
                    var realisasi = '-';
                    var capaian = '-';
                    if (item.semester.length > 0) {
                        item.semester.forEach(function (itemKinerja) {
                            if (itemKinerja.id_semester == itemSemester.id_semester) {
                                capaian = ((itemKinerja.realisasi_renstra / itemKinerja.target_renstra) * 100).toFixed(2);
                                target = itemKinerja.target_renstra;
                                realisasi =itemKinerja.realisasi_renstra;
                                jmlCapaian[itemSemester.id_semester] += parseFloat(capaian);
                            }
                        });
                    }

                        template += "<th class='text-center " + bg_semester[indexSemester] + "'>"+target+"</th>";
                        template += "<th class='text-center " + bg_semester[indexSemester] + "'>"+realisasi+"</th>";
                        template += "<th class='text-center " + bg_semester[indexSemester] + "'>"+capaian+"</th>";
                });
                template += "</tr>";
            });


            template += "</tbody><tfoot>" +
                "<th colspan='3'>RATA-RATA CAPAIAN</th>";
            semester.forEach(function (itemSemester, indexSemester) {
                template += "<th class='text-center " + bg_semester[indexSemester] + "' colspan='2'></th>" +
                    "<th class='text-center " + bg_semester[indexSemester] + "'>" + (jmlCapaian[itemSemester.id_semester] / indikator_kinerja.length) + "%</th>";
            });
        }
        template += "</tfoot></table></div>";
        return template;
    }

    function templateProgram(program){
        var template = "<div class='table-responsive'><table class='table table-bordered table-striped'>";
        template += "<thead>" +
            "<tr>" +
            "<th rowspan='3' class='text-center' style='vertical-align: middle'>No</th>" +
            "<th rowspan='3' class='text-center' style='vertical-align: middle'>Program/Kegiatan</th>" +
            "<th rowspan='3' class='text-center' style='vertical-align: middle'>Indikator Program/Kegiatan</th>"+
            "<th rowspan='3' class='text-center' style='vertical-align: middle'>Aksi Kegiatan</th>";
        semester.forEach(function (item, indexSemester){
            template += "<th colspan='6' class='text-center "+bg_semester[indexSemester]+"' style='vertical-align: middle'>"+item.semester+"</th>";
            template += "<th rowspan='3' class='text-center "+bg_semester[indexSemester]+"' style='vertical-align: middle'>Faktor Pendorong</th>";
            template += "<th rowspan='3' class='text-center "+bg_semester[indexSemester]+"' style='vertical-align: middle'>Faktor Penghambat</th>";
        });
        template += "</tr>"+"<tr>";
        semester.forEach(function (item, indexSemester){
            template += "<th colspan='2' class='text-center "+bg_semester[indexSemester]+"'>Kinerja</th>";
            template += "<th colspan='2' class='text-center "+bg_semester[indexSemester]+"'>Anggaran</th>";
            template += "<th colspan='2' class='text-center "+bg_semester[indexSemester]+"'>Prosentase Capaian</th>";
        });
        template += "</tr>"+"<tr>";
        semester.forEach(function (item, indexSemester){
            template += "<th class='text-center "+bg_semester[indexSemester]+"'>Target</th>";
            template += "<th class='text-center "+bg_semester[indexSemester]+"'>Realisasi</th>";
            template += "<th class='text-center "+bg_semester[indexSemester]+"'>Pagu</th>";
            template += "<th class='text-center "+bg_semester[indexSemester]+"'>Realisasi</th>";
            template += "<th class='text-center "+bg_semester[indexSemester]+"'>Kinerja</th>";
            template += "<th class='text-center "+bg_semester[indexSemester]+"'>Anggaran</th>";
        });
        template += "</tr>" +
            "</thead><tbody>";

        var jmlCapaian = {};
        var jmlAnggaranCapaian = {};
        var pembagi = 0;
        if(program) {
            program.forEach(function (item) {
                template += "<tr>" +
                    "<td class='text-center bg-grey-200'>" + item.urut + "</td>" +
                    "<td class='bg-grey-200'>" + item.uraian_parent + "</td>" +
                    "<td class='bg-grey-200'>" + item.uraian + "</td>" +
                    "<td class='bg-grey-200'>" + (item.definisi_operasional ? item.definisi_operasional : '-') + "</td>";
                semester.forEach(function (itemSemester, indexSemester) {
                    if (!jmlCapaian[itemSemester.id_semester])
                        jmlCapaian[itemSemester.id_semester] = 0;
                    if (!jmlAnggaranCapaian[itemSemester.id_semester])
                        jmlAnggaranCapaian[itemSemester.id_semester] = 0;

                    var targetCapaian = "-";
                    var anggaranCapaian = "-";
                    var isExist = false;
                    item.semester.forEach(function (itemKinerja) {
                        if (itemKinerja.id_semester == itemSemester.id_semester) {
                            isExist = true;
                            if (itemKinerja.target_renstra == null) itemKinerja.target_renstra = 0;
                            if (itemKinerja.realisasi_renstra == null) itemKinerja.realisasi_renstra = 0;

                            if (itemKinerja.realisasi_renstra) targetCapaian = ((itemKinerja.realisasi_renstra / itemKinerja.target_renstra) * 100).toFixed(2);
                            else targetCapaian = 0;
                            jmlCapaian[itemSemester.id_semester] += parseFloat(targetCapaian);

                            template += "<td class='text-center " + bg_semester_group[indexSemester] + "'>" + itemKinerja.target_renstra + "</td>";
                            template += "<td class='text-center " + bg_semester_group[indexSemester] + "'>" + itemKinerja.realisasi_renstra + "</td>";
                        }
                    });
                    if (isExist == false) {
                        template += "<td class='text-center'>-</td>";
                        template += "<td class='text-center'>-</td>";
                    }
                    isExist = false;
                    item.anggaran.forEach(function (itemAnggaran) {
                        if (itemAnggaran.id_semester == itemSemester.id_semester) {
                            isExist = true;
                            if (itemAnggaran.target_renstra == null) itemAnggaran.target_renstra = 0;
                            if (itemAnggaran.realisasi_renstra == null) itemAnggaran.realisasi_renstra = 0;

                            if (itemAnggaran.realisasi_renstra) anggaranCapaian = ((itemAnggaran.realisasi_renstra / itemAnggaran.target_renstra) * 100).toFixed(2);
                            else anggaranCapaian = 0;

                            jmlAnggaranCapaian[itemSemester.id_semester] += parseFloat(anggaranCapaian);

                            template += "<td class='text-center " + bg_semester_group[indexSemester] + "'>" + formatCurrency(itemAnggaran.target_renstra, ",", ".") + "</td>";
                            template += "<td class='text-center " + bg_semester_group[indexSemester] + "'>" + formatCurrency(itemAnggaran.realisasi_renstra, ",", ".") + "</td>";
                        }
                    });
                    if (isExist == false) {
                        template += "<td class='text-center " + bg_semester_group[indexSemester] + "'>-</td>";
                        template += "<td class='text-center " + bg_semester_group[indexSemester] + "'>-</td>";
                    }

                    template += "<td class='text-center " + bg_semester_group[indexSemester] + "'>" + targetCapaian + "%</td>";
                    template += "<td class='text-center " + bg_semester_group[indexSemester] + "'>" + anggaranCapaian + "%</td>";
                    template += "<td class='text-center " + bg_semester_group[indexSemester] + "'></td>";
                    template += "<td class='text-center " + bg_semester_group[indexSemester] + "'></td>";
                });
                template += "</tr>";

                item.kegiatan.forEach(function (itemKegiatan) {
                    if(item.id_detail_renstra == itemKegiatan.id_ik) {
                        template += "<tr>" +
                            "<td class='text-center'>" + item.urut+'.'+itemKegiatan.urut + "</td>" +
                            "<td>" + itemKegiatan.uraian_parent + "</td>" +
                            "<td>" + itemKegiatan.uraian + "</td>" +
                            "<td>" + (itemKegiatan.definisi_operasional ? itemKegiatan.definisi_operasional : '-') + "</td>";
                        semester.forEach(function (itemSemester, indexSemester) {
                            if (!jmlCapaian[itemSemester.id_semester])
                                jmlCapaian[itemSemester.id_semester] = 0;
                            if (!jmlAnggaranCapaian[itemSemester.id_semester])
                                jmlAnggaranCapaian[itemSemester.id_semester] = 0;

                            var targetCapaian = "-";
                            var anggaranCapaian = "-";
                            var isExist = false;
                            itemKegiatan.semester.forEach(function (itemKinerja) {
                                if (itemKinerja.id_semester == itemSemester.id_semester) {
                                    isExist = true;
                                    targetCapaian = ((itemKinerja.realisasi_renstra / itemKinerja.target_renstra) * 100).toFixed(2);
                                    jmlCapaian[itemSemester.id_semester] += parseFloat(targetCapaian);

                                    template += "<td class='text-center " + bg_semester[indexSemester] + "'>" + itemKinerja.target_renstra + "</td>";
                                    template += "<td class='text-center " + bg_semester[indexSemester] + "'>" + itemKinerja.realisasi_renstra + "</td>";
                                }
                            });
                            if (isExist == false) {
                                template += "<td class='text-center " + bg_semester[indexSemester] + "'>-</td>";
                                template += "<td class='text-center " + bg_semester[indexSemester] + "'>-</td>";
                            }
                            isExist = false;
                            itemKegiatan.anggaran.forEach(function (itemAnggaran) {
                                if (itemAnggaran.id_semester == itemSemester.id_semester) {
                                    isExist = true;
                                    anggaranCapaian = ((itemAnggaran.realisasi_renstra / itemAnggaran.target_renstra) * 100).toFixed(2);
                                    jmlAnggaranCapaian[itemSemester.id_semester] += parseFloat(anggaranCapaian);

                                    template += "<td class='text-center " + bg_semester[indexSemester] + "'>" + formatCurrency(itemAnggaran.target_renstra, ",", ".") + "</td>";
                                    template += "<td class='text-center " + bg_semester[indexSemester] + "'>" + formatCurrency(itemAnggaran.realisasi_renstra, ",", ".") + "</td>";
                                }
                            });
                            if (isExist == false) {
                                template += "<td class='text-center " + bg_semester[indexSemester] + "'>-</td>";
                                template += "<td class='text-center " + bg_semester[indexSemester] + "'>-</td>";
                            }

                            template += "<td class='text-center " + bg_semester[indexSemester] + "'>" + targetCapaian + "%</td>";
                            template += "<td class='text-center " + bg_semester[indexSemester] + "'>" + anggaranCapaian + "%</td>";
                            template += "<td class='text-center " + bg_semester[indexSemester] + "'></td>";
                            template += "<td class='text-center " + bg_semester[indexSemester] + "'></td>";
                        });
                        template += "</tr>";
                        pembagi++;
                    }
                });
                pembagi++;
            });
            template += "</tbody><tfoot>";

            template += "<tr>" +
                "<th colspan='4'>RATA-RATA CAPAIAN</th>";
            semester.forEach(function (item, indexSemester) {
                template += "<th class='text-center " + bg_semester[indexSemester] + "' colspan='4'></th>";
                template += "<th class='text-center " + bg_semester[indexSemester] + "'>" + (jmlCapaian[item.id_semester] / pembagi).toFixed(2) + "%</th>";
                template += "<th class='text-center " + bg_semester[indexSemester] + "'>" + (jmlAnggaranCapaian[item.id_semester] / pembagi).toFixed(2) + "%</th>";
                template += "<th class='text-center " + bg_semester[indexSemester] + "' colspan='2'></th>";
            });
            template += "</tr>";
        }

        template += "</tfoot></table></div>";
        return template;
    }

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