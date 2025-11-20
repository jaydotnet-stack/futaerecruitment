<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

	error_reporting(0);
	session_start();

	class Divisionalmeeting extends CI_Controller {
		var $data  	= 	array();
		var $csrf  	= 	array();
		var $token;

		# This is a constructor
		# ---------------------
		public function __construct(){
			parent::__construct();
			$this->load->model('divmeetingmodel','divmeet');
			$this->load->helper(array('form', 'url'));
			$this->load->library('form_validation');				
			$this->csrf['name'] 	=	$this->security->get_csrf_token_name();
			$this->csrf['hash'] 	=	$this->security->get_csrf_hash();	
			$this->token 			=	$this->security->get_csrf_hash();
		}

		# -----------------
		# CALLING OF VIEWS
		# -----------------
		public function index(){	
			$this->getaccesslogin();
		}

		# login interface for the divisional Meeting
		# ------------------------------------------
		public function getaccesslogin(){
			require_once('systemgenerics.php');
			$_SESSION['accessid']	 	=	"";
			$_SESSION['accessname']	 	=	"";
			$_SESSION['accessstatus']	=	"AD";
			$_SESSION['divisioncode']	=	"";
			$_SESSION['divisionname']	=	"";
			$_SESSION['divisiontype']	=	"";
			$_SESSION['meetingid']		=	0;
			$_SESSION['meetingtitle']	=	"";
			$this->data['csrf']  		= 	$this->csrf;
			$this->data['loginscript']  = 	$this->load->view('links/divmeetjs.php', '', TRUE);
			$this->load->view('divisionalmeeting/login.php', $this->data);				
		}

		# ------------------------------------------------ 
		# SECTION FOR CALLING BASIC TRANSACTION INTERFACES
		#------------------------------------------------- 
		public function entermeeting(){
			$_SESSION['senatorref']		=	3;
			if (isset($_SESSION['accessstatus']) && $_SESSION['accessstatus']=='AG'){
				if ($_SESSION['accessid']!='' && $_SESSION['divisioncode']!=''){
					require_once('dependencies.php');
					$meetingid					=	$_SESSION['meetingid'];
					$this->data['csrf']  		= 	$this->csrf;
					$this->data['meetingid']  	= 	$_SESSION['meetingid'];
					$this->data['meetingtitle']	= 	$_SESSION['meetingtitle'];
					$this->data['divisioncode']	= 	$_SESSION['divisioncode'];
					$this->data['divisionname']	= 	$_SESSION['divisionname'];
					$this->data['getagenda']	=	$this->divmeet->loadagenda($meetingid);
					$this->data['transactjs']   = 	$this->load->view('links/divmeetjs.php', '', TRUE);
					$this->load->view('divisionalmeeting/meetboard', $this->data);
				}else{
					redirect('meet');
				}
			}else{
				redirect('meet');
			}			
		}
		# ----------------------
		# TRANSACTION WITH MODEL
		#-----------------------
		public function validateuser(){
			$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
			if ($serverrequest =='POST'){			
				$result = $this->divmeet->validateuser();
				echo $result;
			}
		}
		#--------------- 
		# LOGOUT SECTION
		# -------------- 
		function logout(){	
			$_SESSION['accessid']	 	=	"";
			$_SESSION['accessname']	 	=	"";
			$_SESSION['accessstatus']	=	"AD";
			$_SESSION['divisioncode']	=	"";
			$_SESSION['divisionname']	=	"";
			$_SESSION['divisiontype']	=	"";
			$_SESSION['meetingid']		=	0;
			$_SESSION['meetingtitle']	=	"";
			$this->session->sess_destroy();	
			redirect('meet');
		}

		# This is ....
	}
	# End of Class

	/* End of file welcome.php */
	/* Location: ./application/controllers/welcome.php */
?>