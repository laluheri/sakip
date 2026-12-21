</div>
<!--===================================================-->
<!--END CONTENT CONTAINER-->




<!--MAIN NAVIGATION-->
<!--===================================================-->
<style>
    .menu-txt{
        font-size: .88em!important;
        font-weight: 700!important;
        color: #3c4045!important;
        text-transform: uppercase;
    }
</style>
<nav id="mainnav-container">
    <div id="mainnav">


        <!--OPTIONAL : ADD YOUR LOGO TO THE NAVIGATION-->
        <!--It will only appear on small screen devices.-->
        <!--================================
        <div class="mainnav-brand">
            <a href="index.html" class="brand">
                <img src="<?php //echo base_url('assets/img/logo.png') ?>" alt="Nifty Logo" class="brand-icon">
                <span class="brand-text">Nifty</span>
            </a>
            <a href="#" class="mainnav-toggle"><i class="pci-cross pci-circle icon-lg"></i></a>
        </div>
        -->



        <!--Menu-->
        <!--================================-->
        <div id="mainnav-menu-wrap">
            <div class="nano">
                <div class="nano-content">

                    <!--Profile Widget-->
                    <!--================================-->
                    <div id="mainnav-profile" class="mainnav-profile">
                        <div class="profile-wrap text-center">
                            <div class="pad-btm">
                                <img class="img-circle img-md" src="<?php echo base_url('assets/img/profile-photos/1.png') ?>" alt="Profile Picture">
                            </div>
                            <a href="#profile-nav" class="box-block" data-toggle="collapse" aria-expanded="false">
                                            <span class="pull-right dropdown-toggle">
                                                <i class="dropdown-caret"></i>
                                            </span>
                                <p class="mnp-name"><?php echo (isset($user)?$user->nama:'') ?></p>
                                <span class="mnp-desc"><?php echo (isset($user)?$user->email:'') ?></span>
                            </a>
                        </div>
                        <div id="profile-nav" class="collapse list-group bg-trans">
                           <!-- <a href="#" class="list-group-item">
                                <i class="demo-pli-male icon-lg icon-fw"></i> View Profile
                            </a>
                            <a href="#" class="list-group-item">
                                <i class="demo-pli-gear icon-lg icon-fw"></i> Settings
                            </a>
                            <a href="#" class="list-group-item">
                                <i class="demo-pli-information icon-lg icon-fw"></i> Help
                            </a>-->
                            <a href="<?php echo base_url('auth/logout') ?>" class="list-group-item">
                                <i class="demo-pli-unlock icon-lg icon-fw"></i> Logout
                            </a>
                        </div>
                    </div>


                    <!--Shortcut buttons-->
                    <!--================================-->
                    <div id="mainnav-shortcut" class="hidden">
                        <ul class="list-unstyled shortcut-wrap">
                            <li class="col-xs-3" data-content="Lock Screen">
                                <a class="shortcut-grid" href="#">
                                    <div class="icon-wrap icon-wrap-sm icon-circle bg-purple">
                                        <i class="demo-pli-lock-2"></i>
                                    </div>
                                </a>
                            </li>
                        </ul>
                    </div>
                    <!--================================-->
                    <!--End shortcut buttons-->


                    <ul id="mainnav-menu" class="list-group">

                        <?php if ((int) ($_SESSION['user']->id_role ?? 0) === \App\Filters\AksesKepalaDaerah::ROLE): ?>
                        <li>
                            <a href="<?= base_url('kepala-daerah/catatan') ?>">
                                <i class="demo-pli-file"></i>
                                <span class="menu-title menu-txt">Catatan Realisasi</span>
                            </a>
                        </li>
                        <?php elseif ((int) ($_SESSION['user']->id_role ?? 0) === \App\Models\ValidasiRenstraOpdModel::ROLE): ?>
                        <li><a href="<?= base_url('validasi-renstra') ?>"><i class="demo-pli-check"></i><span class="menu-title menu-txt">Validasi Perencanaan</span></a></li>
                        <li><a href="<?= base_url('validasi-realisasi') ?>"><i class="demo-pli-bar-chart"></i><span class="menu-title menu-txt">Validasi Realisasi</span></a></li>
                        <?php else: ?>
                        <li class="list-divider"></li>
                        <li>
                            <a href="<?php echo base_url('apps/dashboard') ?>">
                                <i class="demo-pli-home"></i>
                                <span class="menu-title menu-txt">Dashboard</span>
                            </a>
                        </li>
                        <li class="list-divider"></li>
                        <li>
                            <a href="<?php echo base_url('sakip/draft') ?>">
                                <i class="demo-pli-file"></i>
                                <span class="menu-title menu-txt">Pohon Kinerja</span>
                            </a>
                        </li>
                        <li class="list-divider"></li>

                        <!--Category name-->
                        <!--<li class="list-header">Perencanaan</li>-->
                        <li>
                            <a href="#" >
                                <i class="demo-pli-check"></i>
                                <span class="menu-title menu-txt">Perencanaan</span>
                                <i class="arrow"></i>
                            </a>
                            <ul class="collapse">
                                <?php if(\App\Filters\AksesInspektorat::canReadAll()){ ?>
                                <li><a href="<?php echo base_url('renstra/visi') ?>">Periode</a></li>
<!--                                <li><a href="--><?php //echo base_url('sakip/draft') ?><!--">Draft pra Perencanaan</a>-->
                                <li><a href="<?php echo base_url('sakip/rencana/rpjmd') ?>">RPJMD</a></li>
                                <?php } ?>
                                <li><a href="<?php echo base_url('sakip/rencana/renstra') ?>">Renstra</a></li>
                                <li><a href="<?php echo base_url('sakip/rencana/rkt') ?>">Rencana Tahunan</a></li>
                                <li><a href="<?php echo base_url('sakip/rencana/anggaran') ?>">Pagu Anggaran</a></li>
                                <?php if (\App\Filters\AksesInspektorat::active() || in_array((int) ($_SESSION['user']->id_role ?? 0), \App\Models\ValidasiRenstraOpdModel::OPERATORS, true)): ?>
                                <li><a href="<?= base_url('validasi-renstra') ?>">Validasi Perencanaan</a></li>
                                <?php endif; ?>


                            </ul>
                        </li>

                     <!--   <li class="list-divider"></li>

                        <li>
                            <a href="#">
                                <i class="demo-pli-medal-2"></i>
                                <span class="menu-title menu-txt">Realisasi</span>
                                <i class="arrow"></i>
                            </a>
                            <ul class="collapse">
                                <li>
                                    <a href="#">
                                        <i class="demo-pli-check"></i>
                                        <span class="menu-title">RPJMD</span>
                                        <i class="arrow"></i>
                                    </a>
                                    <ul class="collapse">
                                        <li><a href="<?php /*echo base_url('sakip/capaian/tahunan/pemda') ?>">Kinerja</a></li>
                                        <li><a href="<?php echo base_url('sakip/capaian/anggaran/pemda') ?>">Realisasi Anggaran</a></li>

                                    </ul>
                                </li>
                                <li>
                                    <a href="#">
                                        <i class="demo-pli-check"></i>
                                        <span class="menu-title">Renstra</span>
                                        <i class="arrow"></i>
                                    </a>

                                    <ul class="collapse">
                                         <li><a href="<?php echo base_url('sakip/capaian/tahunan/opd') ?>">Tahunan</a>
                                        <li><a href="<?php echo base_url('sakip/capaian/triwulan/opd') ?>">Triwulan</a></li>
                                        <li><a href="<?php echo base_url('sakip/capaian/anggaran/opd')*/ ?>">Realisasi Anggaran</a></li>

                                    </ul>
                                </li>

                            </ul>
                        </li>-->

                        <li class="list-divider"></li>

                        <li>
                            <a href="#">
                                <i class="demo-pli-bar-chart"></i>
                                <span class="menu-title menu-txt">Realisasi Kinerja</span>
                                <i class="arrow"></i>
                            </a>
                            <ul class="collapse">
                                <?php if(\App\Filters\AksesInspektorat::canReadAll()){ ?>
                                <li>
                                    <a href="#">
                                        <i class="demo-pli-check"></i>
                                        <span class="menu-title">RPJMD</span>
                                        <i class="arrow"></i>
                                    </a>
                                    <ul class="collapse">
                                        <li><a href="<?php echo base_url('sakip/progress/bulanan/pemda') ?>">Bulanan</a></li>
                                    </ul>
                                </li>
                                <?php } ?>
                                <li>
                                    <a href="#">
                                        <i class="demo-pli-check"></i>
                                        <span class="menu-title">Renstra</span>
                                        <i class="arrow"></i>
                                    </a>

                                    <ul class="collapse">
                                        <li><a href="<?php echo base_url('sakip/progress/bulanan/opd') ?>">Bulanan</a>
                                        <li><a href="<?php echo base_url('sakip/progress/anggaran') ?>">Realisasi Anggaran</a></li>

                                    </ul>
                                </li>
                                <?php if (\App\Filters\AksesInspektorat::active() || in_array((int) ($_SESSION['user']->id_role ?? 0), \App\Models\ValidasiRenstraOpdModel::OPERATORS, true)): ?>
                                    <li><a href="<?= base_url('validasi-realisasi') ?>">Validasi Realisasi</a></li>
                                <?php endif; ?>
<!--                                <li>-->
<!--                                    <a href="--><?php //echo base_url("sakip/progress/variabel"); ?><!--">-->
<!--                                        <i class="demo-pli-check"></i>-->
<!--                                        <span class="menu-title">Varibel Ukur</span>-->
<!--                                    </a>-->
<!--                                </li>-->
                            </ul>
                        </li>
                        <!--Menu list item-->

                        <li class="list-divider"></li>

                        <!--Category name-->
                       <!-- <li class="list-header">Laporan</li>-->
                        <li>
                            <a href="#">
                                <i class="demo-pli-file"></i>
                                <span class="menu-title menu-txt">Laporan</span>
                                <i class="arrow"></i>
                            </a>

                            <ul class="collapse">
                                <li><a href="<?php echo base_url('sakip/laporan/lkjip') ?>">LKJIP</a></li>
                                <li><a href="<?php echo base_url('sakip/laporan/pk') ?>">PK</a></li>
                                <li><a href="<?php echo base_url('sakip/laporan/dokumen') ?>">Dokumen</a></li>
                                <?php if (\App\Controllers\LaporanPublik::UPLOAD_ENABLED && (int) ($_SESSION['user']->id_role ?? 0) === 1): ?>
                                <li><a href="<?= base_url('sakip/laporan-publik') ?>">Unggah LKjIP dan PK Publik</a></li>
                                <?php endif; ?>
                               <!-- <li><a href="<?php //echo base_url('sakip/laporan/evaluasi/program') ?>">Evaluasi Program/Kegiatan</a></li>-->
                               <!-- <li><a href="<?php //echo base_url('sakip/laporan/rpjmd') ?>">RPJMD</a></li>
                                <li><a href="<?php //echo base_url('sakip/laporan/renstra') ?>">Renstra</a></li>
                                <li><a href="<?php //echo base_url('renstra/laporan') ?>">Triwulan</a></li>
                                <li><a href="<?php //echo base_url('renstra/laporan/capaian') ?>">Capaian</a></li>-->

                            </ul>
                        </li>

                        <?php if (\App\Filters\AksesInspektorat::canReadAll()): ?>
                        <li class="list-divider"></li>
                        <li>
                            <a href="#">
                                <i class="demo-pli-file"></i>
                                <span class="menu-title menu-txt">E-Monev</span>
                                <i class="arrow"></i>
                            </a>
                            <ul class="collapse">
                                <li><a href="/sakip/emonev-rpjmd">RPJMD</a></li>
                                <li><a href="/sakip/emonev-renstra">Renstra</a></li>
                            </ul>
                        </li>
                        <li class="list-divider"></li>
                        <li>
                            <a href="#">
                                <i class="demo-pli-file"></i>
                                <span class="menu-title menu-txt">Evaluasi Inspektorat</span>
                                <i class="arrow"></i>
                            </a>
                            <ul class="collapse">
                                <li><a href="<?= base_url('sakip/inspektorat') ?>">Evaluasi Input OPD</a></li>
                                <li><a href="<?= base_url('sakip/inspektorat/nilai-lhe') ?>">Nilai LHE</a></li>
                                <li><a href="<?= base_url(\App\Filters\AksesInspektorat::active() ? 'sakip/inspektorat/dokumen' : 'sakip/laporan/dokumen') ?>">Dokumen LHE AKIP</a></li>
                            </ul>
                        </li>
                        <?php endif; ?>

                        <?php if(false){ ?>
                        <li class="list-divider"></li>
                        <!--Category name-->
                        <!-- <li class="list-header">Laporan</li>-->
                        <li>
                            <a href="#">
                                <i class="demo-pli-file"></i>
                                <span class="menu-title menu-txt">SIMBANGDA</span>
                                <i class="arrow"></i>
                            </a>

                            <ul class="collapse">
                                <li><a href="<?php echo base_url('sakip/laporan/realisasi/zoning') ?>">Zoning Realisasi Fisik & Keuangan</a></li>
                                <li><a href="<?php echo base_url('sakip/laporan/realisasi/keuangan') ?>">Realisasi Keuangan (Rekap Per Kota)</a></li>
                                 <li><a href="<?php echo base_url('sakip/laporan/realisasi/fisik') ?>">Data Realisasi Fisik (Rekap Per Kota)</a></li>
                                <li><a href="<?php echo base_url('sakip/laporan/realisasi/all') ?>">Data Realisasi Fisik dan Keuangan</a></li>
                                <li><a href="<?php echo base_url('sakip/laporan/realisasi/target') ?>">Data Target Anggaran OPD</a></li>
                                <li><a href="<?php echo base_url('sakip/laporan/realisasi/kas') ?>">Data Anggaran Kas</a></li>
                                <li><a href="<?php echo base_url('sakip/laporan/realisasi/realkas') ?>">Realisasi Anggaran Kas</a></li>
                            </ul>
                        </li>
                        <?php } ?>
                        <?php if(\App\Filters\AksesInspektorat::canReadAll()) { ?>
                            <li class="list-divider"></li>

                            <!--Category name-->
                            <li class="list-header">Setting</li>

                            <!--Menu list item-->
                            <li>
                                <a href="#">
                                    <i class="demo-pli-computer-secure"></i>
                                    <span class="menu-title">Master</span>
                                    <i class="arrow"></i>
                                </a>

                                <!--Submenu-->
                                <ul class="collapse">
                                    <li><a href="<?php echo base_url('module/master/unit') ?>">Perangkat Daerah</a></li>
                                    <li><a href="<?php echo base_url('module/master/satuan') ?>">Satuan</a></li>
                                    <li><a href="<?= base_url('module/master/nomenklatur') ?>">Tambahan Klasifikasi</a></li>
                                    <?php if (\App\Filters\AksesInspektorat::canReadAll()) {
                                        ?>
                                        <li><a href="/module/master/pejabat">Pejabat Penandatangan</a></li>
                                        <li><a href="<?php echo base_url('module/master/users') ?>">Users</a></li>
                                        <?php
                                    } ?>

                                </ul>
                            </li>
                            <?php if (\App\Filters\AksesInspektorat::canReadAll()) {
                                ?>
                                <li><a href="<?php echo base_url('module/master/setting') ?>"><i
                                                class="demo-pli-check"></i>
                                        <span class="menu-title"> Jadwal Pengisian Data </span></a></li>
                                <?php
                            }
                        }?>

                        <?php endif; ?>
                       </ul>

                </div>
            </div>
        </div>
        <!--================================-->
        <!--End menu-->

    </div>
</nav>
<!--===================================================-->
<!--END MAIN NAVIGATION-->

</div>
