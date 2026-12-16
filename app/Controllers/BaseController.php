<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * Class BaseController
 *
 * BaseController provides a convenient place for loading components
 * and performing functions that are needed by all your controllers.
 * Extend this class in any new controllers:
 *     class Home extends BaseController
 *
 * For security be sure to declare any new methods as protected or private.
 */

class BaseController extends Controller
{
    private $scripts = array();
    private $styles = array();

    public static $PLUGINS_DATATABLE = "datatable";
    public static $PLUGINS_BSTABLE = "bstable";
    public static $PLUGINS_SELECT2 = "select2";
    public static $PLUGINS_NESTABLE = "nestable";
    public static $PLUGINS_FORMVALIDATION = "formValidation";
    public static $PLUGINS_WIZARD = "wizard";
    public static $PLUGINS_EDITOR = "editor";
    public static $PLUGINS_DATATABLE_ROWGROUP = "datatablerowgroup";
    public static $PLUGINS_MASKMONEY = "maskmoney";
    public static $PLUGINS_TABLE2EXCEL = "table2excel";
    public static $PLUGINS_TREE_TABLE = "jstreetable";
    public static $PLUGINS_SWEETALERT = "sweetalert";
    public static $PLUGINS_FLOT = "flot";
    public static $PLUGINS_D3_ORG_CHART = "d3_orgchart";
    public static $PLUGINS_MENTION_TRIBUTE = "mention_tribute";
	/**
	 * An array of helpers to be loaded automatically upon
	 * class instantiation. These helpers will be available
	 * to all other controllers that extend BaseController.
	 *
	 * @var array
	 */
	protected $helpers = [];

	/**
	 * Constructor.
	 *
	 * @param RequestInterface  $request
	 * @param ResponseInterface $response
	 * @param LoggerInterface   $logger
	 */
	public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
	{
		// Do Not Edit This Line
		parent::initController($request, $response, $logger);
        $this->session = \Config\Services::session();
        $this->cache = \Config\Services::cache();
        helper("Base");

		//--------------------------------------------------------------------
		// Preload any models, libraries, etc, here.
		//--------------------------------------------------------------------
		// E.g.: $this->session = \Config\Services::session();
	}

    protected function addScript($filePath)
    {
        if (!empty($filePath) and preg_match("/^http/i", $filePath)) {
            array_push($this->scripts, $filePath);
            return;
        }
        if (is_readable($filePath)) {
            array_push($this->scripts, base_url($filePath));
            return;
        }
    }

    protected function getScripts()
    {
        return $this->scripts;
    }

    protected function addStyle($filePath)
    {
        if (!empty($filePath) and preg_match("/^http/i", $filePath)) {
            array_push($this->styles, $filePath);
            return;
        }
        if (is_readable($filePath)) {
            array_push($this->styles, base_url($filePath));
            return;
        }
    }

    protected function getStyles()
    {
        return $this->styles;
    }

    protected function validationScope($user): array
    {
        if (!\App\Filters\AksesInspektorat::active()) {
            return [(new \App\Models\ValidasiRenstraOpdModel())->assignedUnit($user), []];
        }
        $units = array_column((new \App\Models\RenstraModel())->findUnit(['kategori_unit' => 'opd']), null, 'id_unit');
        $id = $this->request->getGet('unit');
        return [$units[is_string($id) ? $id : $user->id_unit] ?? null, $units];
    }

    protected function show($template = '', array &$data = array())
    {
        $data['content'] = $template;
        $this->renderAssets('apps/page', $data);
    }

    private function renderAssets($template = '', &$data = array())
    {
        $data['scripts'] = $this->scripts;
        $data['styles'] = $this->styles;
        echo view($template, $data);
    }

    protected function addPlugins($key)
    {
        switch ($key) {
            case BaseController::$PLUGINS_DATATABLE :
                $this->addStyle("assets/plugins/datatables/media/css/dataTables.bootstrap.css");
                $this->addStyle("assets/plugins/datatables/extensions/Responsive/css/responsive.dataTables.min.css");
                $this->addStyle("assets/plugins/datatables/extensions/RowGroup/rowGroup.dataTables.min.css");
                $this->addStyle("assets/plugins/datatables/extensions/Buttons/css/buttons.dataTables.min.css");
                $this->addStyle("assets/plugins/datatables/extensions/Buttons/css/buttons.bootstrap.min.css");

                $this->addScript("assets/plugins/datatables/media/js/jquery.dataTables.min.js");
                $this->addScript("assets/plugins/datatables/media/js/dataTables.bootstrap.js");
                $this->addScript("assets/plugins/datatables/extensions/Responsive/js/dataTables.responsive.min.js");
                //$this->addScript("assets/plugins/datatables/extensions/RowGroup/jquery-3.5.1.js");
                //$this->addScript("assets/plugins/datatables/extensions/RowGroup/jquery.dataTables.min.js");
                $this->addScript("assets/plugins/datatables/extensions/RowGroup/dataTables.rowGroup.min.js");
                $this->addScript("assets/plugins/datatables/extensions/Buttons/js/dataTables.buttons.min.js");
                $this->addScript("assets/plugins/datatables/extensions/Buttons/js/jszip.min.js");
                $this->addScript("assets/plugins/datatables/extensions/Buttons/js/buttons.html5.min.js");
                $this->addScript("assets/plugins/datatables/extensions/Buttons/js/buttons.print.min.js");
                break;
            case BaseController::$PLUGINS_BSTABLE :
                $this->addStyle("assets/plugins/bootstrap-table/bootstrap-table.min.css");
                $this->addStyle("assets/plugins/x-editable/css/bootstrap-editable.css");

                $this->addScript("assets/plugins/x-editable/js/bootstrap-editable.min.js");
                $this->addScript("assets/plugins/bootstrap-table/bootstrap-table.min.js");
                $this->addScript("assets/plugins/bootstrap-table/extensions/editable/bootstrap-table-editable.js");
                break;
            case BaseController::$PLUGINS_SELECT2 :
                $this->addStyle("assets/plugins/select2/css/select2.min.css");

                $this->addScript("assets/plugins/select2/js/select2.min.js");
                break;
            case BaseController::$PLUGINS_NESTABLE :
                $this->addStyle("assets/vendors/nestable/nestable.min.css");

                $this->addScript("assets/vendors/nestable/jquery.nestable.min.js");
                break;
            case BaseController::$PLUGINS_FORMVALIDATION :
                $this->addStyle("assets/vendors/formvalidation/formValidation.css");

                $this->addScript("assets/vendors/formvalidation/formValidation.js");
                $this->addScript("assets/vendors/formvalidation/framework/bootstrap4.js");
                break;
            case BaseController::$PLUGINS_WIZARD :
                $this->addStyle("assets/vendors/jquery-wizard/jquery-wizard.css");

                $this->addScript("assets/vendors/jquery-wizard/jquery-wizard.js");
                $this->addScript("assets/remark/js/global/Plugin/jquery-wizard.js");
                break;
            case BaseController::$PLUGINS_EDITOR :
                $this->addStyle("assets/vendors/summernote/summernote.css");

                $this->addScript("assets/vendors/summernote/summernote.min.js");
                //$this->addScript("assets/remark/js/global/Plugin/summernote.js");
                break;
            case BaseController::$PLUGINS_DATATABLE_ROWGROUP :
                $this->addScript("assets/vendors/datatables/dataTables.rowsGroup.js");
                break;
            case BaseController::$PLUGINS_MASKMONEY :
                $this->addScript("assets/plugins/jquery-maskmoney/jquery.maskMoney.min.js");
                break;
            case BaseController::$PLUGINS_TABLE2EXCEL :
                $this->addScript("assets/vendors/table2excel/jquery.table2excel.min.js");
                break;
            case BaseController::$PLUGINS_SWEETALERT :
                $this->addScript("assets/plugins/sweetalert/sweetalert.min.js");
                break;
            case BaseController::$PLUGINS_TREE_TABLE:
                $this->addStyle("assets/plugins/treetable/css/jquery.treetable.css");
                $this->addScript("assets/plugins/treetable/jquery.treetable.min.js");
                break;
            case BaseController::$PLUGINS_FLOT:
                $this->addStyle("assets/plugins/treetable/css/jquery.treetable.css");
                $this->addScript("assets/plugins/flot-charts/jquery.flot.min.js");
                $this->addScript("assets/plugins/flot-charts/jquery.flot.categories.min.js");
                $this->addScript("assets/plugins/flot-charts/jquery.flot.orderBars.min.js");
                $this->addScript("assets/plugins/flot-charts/jquery.flot.tooltip.min.js");
                $this->addScript("assets/plugins/flot-charts/jquery.flot.resize.min.js");
                break;
            case BaseController::$PLUGINS_D3_ORG_CHART:
                $this->addScript("assets/vendors/d3-orgchart/d3.v7.min.js");
                $this->addScript("assets/vendors/d3-orgchart/d3-org-chart@2.js");
                $this->addScript("assets/vendors/d3-orgchart/d3-flextree.js");
                $this->addScript("assets/vendors/d3-orgchart/jspdf.umd.min.js");
                break;
            case BaseController::$PLUGINS_MENTION_TRIBUTE:
                $this->addStyle("assets/vendors/tribute/tribute.css");
                $this->addScript("assets/vendors/tribute/tribute.min.js");
                break;
            default :
                break;
        }
    }

    protected function microtime(){
        $timestamp = round(microtime(true)*1000);
        return $timestamp;
    }
}
