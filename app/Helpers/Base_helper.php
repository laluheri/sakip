<?php
function currency_rupiah($jumlah)
{
    return 'Rp. ' . number_format($jumlah, 0, '', '.') . ',-';
}

function format_tgl($mysql_date, $formatBulan="M"){
    $nama_bulan = ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];
    $time = strtotime($mysql_date);
    if($formatBulan === "M")
        return date("d", $time). ' ' . $nama_bulan[(intval(date("m", $time))-1)]. ' '. date('Y', $time);
    else
        return date("d/m/Y", $time);
}
function formatBytes($size, $precision = 2)
{
    $base = log($size, 1024);
    $suffixes = array('', 'Kb', 'Mb', 'Gb', 'Tb');

    return round(pow(1024, $base - floor($base)), $precision) .' '. $suffixes[floor($base)];
}


function get_uuid()
{
    $CI =& get_instance();
    return $CI->generalmodel->get_uuid();
}

function get_next_id($database, $table, $primary_key, $prefix=null, $jumlah_nol=6)
{
    $CI =& get_instance();
    return $CI->mastermodel->get_next_id($database, $table, $primary_key, $prefix, $jumlah_nol);
}

function do_uploaded_file($folder, $var = "file", $preffix = "", $replace_name = null, $allowed = null, $max_size=null)
{
    if ($allowed == null)
        $allowed = 'png,jpg,jpeg,gif,pdf'; //,doc,docx,xls,xlsx,ppt,pptx
    if ($max_size == null)
        $max_size = 6291456; //6 MB
    $mode = 755;
    $extension_allowed = explode(',', $allowed);

    if (isset($_FILES[$var])) {
        $result = array();
        if (is_array($_FILES[$var]['name'])) {
            foreach ($_FILES[$var]['name'] as $key => $value) {
                if ($_FILES[$var]['error'][$key] !== UPLOAD_ERR_OK) {
                    array_push($result,array("status" => false, "reason"=>upload_error_code($_FILES[$var]['error'][$key])));
                    return $result;
                }
                if (empty($value)) {
                    array_push($result,array("status" => false, "reason"=>"Tidak ada file yang di upload"));
                    continue;
                }
                $file_name = $value;

                $array_file_name = explode('.', $value);
                $extension = strtolower(end($array_file_name));

                $new_file_name = $preffix . $file_name;
                if ($replace_name != null)
                    $new_file_name = $preffix . $replace_name . "." . $extension;
                $file_directory_saved = "".$folder;
                if (!file_exists("uploads/". $file_directory_saved)) {
                    mkdir("uploads/". $file_directory_saved, $mode, true);
                }

                if (in_array($extension, $extension_allowed)) {
                    if($max_size >= $_FILES[$var]['size'][$key]) {
                        $resultCurl = move_uploaded_file($_FILES[$var]['tmp_name'][$key], "uploads/".trim($file_directory_saved, "/")."/".$new_file_name);
                        if($resultCurl) {
                            array_unshift($result, array(
                                "file_loc" => $folder . "/" . $new_file_name,
                                "file_size" => $_FILES[$var]['size'][$key],
                                "file_name" => $new_file_name,
                                "file_name_ori" => $_FILES[$var]['name'][$key],
                                "file_type" => $_FILES[$var]['type'][$key],
                                "id_in_array" => $key
                            ));
                        }else{
                            array_push($result, array("status" => false, "reason" => $resultCurl->reason));
                        }
                    }else{
                        array_push($result, array("status" => false, "reason"=>"Ukuran file terlalu besar, ukuran maksimal 6 Mb"));
                    }
                } else {
                    array_push($result, array("status" => false, "reason"=>"Tipe file tidak di perbolehkan"));
                }
            }
        }
        else {
            if ($_FILES[$var]['error'] !== UPLOAD_ERR_OK) {
                $result = array("status" => false, "reason"=>upload_error_code($_FILES[$var]['error']));
                return $result;
            }
            if (empty($_FILES[$var]['name'])) {
                $result = array("status" => false, "reason"=>"Tidak ada file yang di upload");
                return $result;
            }

            $file_name = $_FILES[$var]['name'];
            $array_file_name = explode('.', $file_name);
            $extension = strtolower(end($array_file_name));

            $new_file_name = $preffix . $file_name;
            if ($replace_name != null)
                $new_file_name = $preffix . $replace_name . "." . $extension;
            $file_directory_saved = "".$folder;
            if (!file_exists("uploads/". $file_directory_saved)) {
                mkdir("uploads/". $file_directory_saved, $mode, true);
            }

            if (in_array($extension, $extension_allowed)) {
                if($max_size >= $_FILES[$var]['size']) {
                    $resultCurl = move_uploaded_file($_FILES[$var]['tmp_name'], "uploads/".trim($file_directory_saved, "/")."/".$new_file_name);
                    if($resultCurl) {
                        $result = array(
                            "file_loc" => $folder . "/" . $new_file_name,
                            "file_size" => $_FILES[$var]['size'],
                            "file_name" => $new_file_name,
                            "file_name_ori" => $_FILES[$var]['name'],
                            "file_type" => $_FILES[$var]['type'],
                            "status" => true
                        );
                    }else{
                        $result = array("status" => false, "reason" => $resultCurl->reason);
                    }
                }else{
                    $result = array("status" => false, "reason"=>"Ukuran file terlalu besar");
                }
            } else {
                $result = array("status" => false, "reason"=>"Tipe file tidak di perbolehkan");
            }
        }
        return $result;
    }
    return array("status" => false, "reason"=>"Tidak ada file yang di upload");
}

function upload_error_code ($code) {
    switch ($code) {
        case UPLOAD_ERR_INI_SIZE:
            $message = "File yang diunggah melebihi aturan upload_max_filesize Server";
            break;
        case UPLOAD_ERR_FORM_SIZE:
            $message = "File yang diunggah melebihi aturan MAX_FILE_SIZE yang ditentukan dalam form HTML";
            break;
        case UPLOAD_ERR_PARTIAL:
            $message = "File yang diunggah tidak lengkap.";
            break;
        case UPLOAD_ERR_NO_FILE:
            $message = "Tidak ada file yang di upload";
            break;
        case UPLOAD_ERR_NO_TMP_DIR:
            $message = "Folder temporary tidak ada di directory server";
            break;
        case UPLOAD_ERR_CANT_WRITE:
            $message = "Gagal menulis file ke disk";
            break;
        case UPLOAD_ERR_EXTENSION:
            $message = "Unggahan file dihentikan oleh ekstensi";
            break;
        default:
            $message = "Kesalahan unggahan tidak dikenal";
            break;
    }
    return $message;
}

function base_url_assets ($renderMinAssets){
    $array = explode('.', $renderMinAssets);
    $extension = end($array);
    if (ENVIRONMENT === 'production' && in_array($extension, array('js','css'))) {
        $newName = rtrim($renderMinAssets, $extension) . "min.".$extension;
        if (is_readable($newName)) {
            return base_url($newName);
        }
        return base_url($renderMinAssets);
    }
    return base_url($renderMinAssets);
}

function get_client_ip()
{
    $ipaddress = '';
    if (isset($_SERVER['HTTP_CLIENT_IP']))
        $ipaddress = $_SERVER['HTTP_CLIENT_IP'];
    else if (isset($_SERVER['HTTP_X_FORWARDED_FOR']))
        $ipaddress = $_SERVER['HTTP_X_FORWARDED_FOR'];
    else if (isset($_SERVER['HTTP_X_FORWARDED']))
        $ipaddress = $_SERVER['HTTP_X_FORWARDED'];
    else if (isset($_SERVER['HTTP_FORWARDED_FOR']))
        $ipaddress = $_SERVER['HTTP_FORWARDED_FOR'];
    else if (isset($_SERVER['HTTP_FORWARDED']))
        $ipaddress = $_SERVER['HTTP_FORWARDED'];
    else if (isset($_SERVER['REMOTE_ADDR']))
        $ipaddress = $_SERVER['REMOTE_ADDR'];
    else
        $ipaddress = 'UNKNOWN';
    return $ipaddress;
}

function sortKodeUrut($x, $y){
    if($x['urut'] == $y['urut']){
        return 0;
    }
    $parseX = explode(".",$x['urut']);
    $parseY = explode(".",$y['urut']);
    $i = 0;
    while (true){
        if(!isset($parseX[$i])) return -1;
        else if(!isset($parseY[$i])) return 1;
        else if($parseX[$i] < $parseY[$i]) return -1;
        else if($parseX[$i] > $parseY[$i]) return 1;
        $i++;
    }
    return 0;
}
