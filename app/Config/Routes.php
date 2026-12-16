<?php

namespace Config;

// Create a new instance of our RouteCollection class.
$routes = Services::routes();

// Load the system's routing file first, so that the app and ENVIRONMENT
// can override as needed.
if (file_exists(SYSTEMPATH . 'Config/Routes.php'))
{
	require SYSTEMPATH . 'Config/Routes.php';
}

/**
 * --------------------------------------------------------------------
 * Router Setup
 * --------------------------------------------------------------------
 */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Home');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(false);
$routes->set404Override();
$routes->setAutoRoute(true);

/*
 * --------------------------------------------------------------------
 * Route Definitions
 * --------------------------------------------------------------------
 */

// We get a performance increase by specifying the default
// route since we don't have to scan directories.
$routes->get('/', 'Home::index');
$routes->get('validasi-realisasi', 'ValidasiRealisasi::index', ['filter' => 'csrf']);
$routes->post('validasi-realisasi/ajukan', 'ValidasiRealisasi::ajukan');
$routes->post('validasi-realisasi/putuskan', 'ValidasiRealisasi::putuskan');
$routes->get('sakip/draft', 'Sakip\Draft::index', ['filter' => 'csrf']);
$routes->get('validasi-renstra', 'ValidasiRenstraOpd::index', ['filter' => 'csrf']);
$routes->post('validasi-renstra/ajukan', 'ValidasiRenstraOpd::ajukan');
$routes->post('validasi-renstra/putuskan', 'ValidasiRenstraOpd::putuskan');
$routes->get('kepala-daerah/catatan', 'CatatanKepalaDaerah::index', ['filter' => 'csrf']);
$routes->post('kepala-daerah/catatan/simpan', 'CatatanKepalaDaerah::simpan');
$routes->get('laporan-publik/unduh/(:num)', 'LaporanPublik::unduh/$1');
$routes->get('laporan-publik/dokumen/(:segment)', 'LaporanPublik::unduhDokumen/$1');
$routes->get('sakip/laporan-publik', 'LaporanPublik::index', ['filter' => 'csrf']);
$routes->post('sakip/laporan-publik/unggah', 'LaporanPublik::unggah');
$routes->get('sakip/emonev-rpjmd', 'Sakip\EmonevRpjmd::index');
$routes->get('sakip/emonev-renstra', 'Sakip\EmonevRpjmd::renstra');
$routes->get('sakip/inspektorat', 'Sakip\Inspektorat::index', ['filter' => 'csrf']);
$routes->post('sakip/inspektorat/dokumen/simpan', 'Sakip\Inspektorat::simpanDokumen');
$routes->get('sakip/inspektorat/dokumen', 'Sakip\Inspektorat::dokumen');
$routes->post('sakip/inspektorat/simpan', 'Sakip\Inspektorat::simpan');
$routes->get('sakip/inspektorat/nilai-lhe', 'Sakip\Inspektorat::nilaiLhe');
$routes->post('sakip/inspektorat/nilai-lhe/simpan', 'Sakip\Inspektorat::simpanNilaiLhe');
$routes->get('sakip/inspektorat/lke', 'Sakip\Inspektorat::lke', ['filter' => 'csrf']);
$routes->post('sakip/inspektorat/lke/simpan', 'Sakip\Inspektorat::simpanLke');

/*
 * --------------------------------------------------------------------
 * Additional Routing
 * --------------------------------------------------------------------
 *
 * There will often be times that you need additional routing and you
 * need it to be able to override any defaults in this file. Environment
 * based routes is one such time. require() additional route files here
 * to make that happen.
 *
 * You will have access to the $routes object within that file without
 * needing to reload it.
 */
if (file_exists(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php'))
{
	require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}
