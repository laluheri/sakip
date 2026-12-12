$(document).ready(function () {
    // $("#unitKerja").treetable({ expandable: true });
    $("#filter_tahun").change(function () {
        location.replace(base_url + "/renstra/laporan/capaian/" + $(this).val());
    });
});