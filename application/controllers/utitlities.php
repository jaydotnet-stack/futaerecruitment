<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

	error_reporting(0);
	session_start();

	class Utitlities extends CI_Controller {
		var $data  	= 	array();
		var $csrf  	= 	array();
		protected $token;
		protected $appemail;
		protected $appcategory;
		protected $appaccesstag;
		protected $appfullname;
		protected $appformnumber;
		# -------------------
		# CONSTRUCTOR MANAGER
		#--------------------	
		public function __construct(){
			parent::__construct();
			$this->load->model('Applicantsmodel','applicant');
			$this->load->helper(array('form', 'url'));
			$this->load->library('form_validation');				
			$this->csrf['name'] 	=	$this->security->get_csrf_token_name();
			$this->csrf['hash'] 	=	$this->security->get_csrf_hash();	
			$this->token 			=	$this->security->get_csrf_hash();
		}
		public function applicantformapplication(){
			if (isset($_SESSION['sitemanageraccess']) && $_SESSION['sitemanageraccess']=='AG'){
				$_SESSION['appaccesstag']="AG";
				$apparr  = explode("~",$_GET['appref']);
				$appcat  = trim($apparr[0]);
				$appnum  = $apparr[1];
				$appinfo = explode("|",$this->applicant->getapplicationinfo($appnum)); 
				require_once('systemgenerics.php');
				$surname  					 =	$appinfo[0];
				$othernames  				 =	$appinfo[1];
				$phoneno  				 	 =	$appinfo[2];
				$emailaddress  				 =	$appinfo[3];
				$this->data['csrf']  		 = 	$this->csrf;
				$this->data['surname']  	 =	$surname;
				$this->data['othernames']  	 =	$othernames;
				$this->data['appcategory'] 	 =	$appcat;
				$this->data['appformnumber'] =	$appnum;
				$this->data['phoneno'] 		 =	$phoneno;
				$this->data['emailaddress']  =	$emailaddress;
				$this->data['admincategory'] =  $_SESSION['sitemanagercategory'];
				if ($appcat=='NON-TEACHING'){
					$this->data['transcript']  	 = 	$this->load->view('links/adminapplicantsjs.php', '', TRUE);
					$this->load->view('sitemanager/applicationform', $this->data);
				}else{
					$this->data['transcript']  	 = 	$this->load->view('links/adminacadapplicantsjs.php', '', TRUE);
					$this->load->view('sitemanager/acadapplicationform', $this->data);
				}
			}else{
				echo "Invalid function call";
			}		
		}
		#--------------- 
		# LOGOUT SECTION
		# -------------- 
		function applicantlogout(){	
			$_SESSION['appaccesstag']	=	"AD";
			$_SESSION['appemail']	 	=	"";
			$_SESSION['appcategory']	=	"";
			$_SESSION['appfullname']	=	"";
			$_SESSION['appformnumber']	=	"";
			$this->session->sess_destroy();	
			redirect('applicants');
		}



		// .........................................
		// JAYTECH MODULE
		//.........................................
		public function applicantformapplicationoralresult(){
			if (isset($_SESSION['sitemanageraccess']) && $_SESSION['sitemanageraccess']=='AG'){
				$_SESSION['appaccesstag']="AG";
				$apparr  = explode("~",$_GET['oralref']);
				$appcat  = trim($apparr[0]);
				$appnum  = $apparr[1];
				$appinfo = explode("|",$this->applicant->getapplicationinfo($appnum)); 
				require_once('systemgenerics.php');
				$surname  					 =	$appinfo[0];
				$othernames  				 =	$appinfo[1];
				$phoneno  				 	 =	$appinfo[2];
				$emailaddress  				 =	$appinfo[3];
				$this->data['csrf']  		 = 	$this->csrf;
				$this->data['surname']  	 =	$surname;
				$this->data['othernames']  	 =	$othernames;
				$this->data['appcategory'] 	 =	$appcat;
				$this->data['appformnumber'] =	$appnum;
				$this->data['phoneno'] 		 =	$phoneno;
				$this->data['emailaddress']  =	$emailaddress;
				$this->data['admincategory'] =  $_SESSION['sitemanagercategory'];
				if ($appcat=='NON-TEACHING'){
					$this->data['transcript']  	 = 	$this->load->view('links/adminapplicantsjs.php', '', TRUE);
					$this->load->view('sitemanager/applicationformoralresult', $this->data);
				}else{
					$this->data['transcript']  	 = 	$this->load->view('links/adminacadapplicantsjs.php', '', TRUE);
					$this->load->view('sitemanager/acadapplicationformoralresult', $this->data);
				}	
			}else{
				echo "Invalid function call";
			}		
		}

	}
	# End of Class

	/* End of file welcome.php */
	/* Location: ./application/controllers/welcome.php */
?>