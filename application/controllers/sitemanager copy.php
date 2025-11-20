<?php if (! defined('BASEPATH')) exit('No direct script access allowed');

error_reporting(0);
session_start();

class Sitemanager extends CI_Controller
{
	protected $data  	= 	array();
	protected $csrf  	= 	array();
	protected $token;
	# This is a constructor
	# ---------------------
	public function __construct()
	{
		parent::__construct();
		$_SESSION['admincat']	=	1;
		require_once('systemgenerics.php');
		$this->load->model('Sitemanagermodel', 'sman');
		$this->load->helper(array('form', 'url'));
		$this->load->library('form_validation');
		$this->csrf['name'] =	$this->security->get_csrf_token_name();
		$this->csrf['hash'] =	$this->security->get_csrf_hash();
		$this->token 		=	$this->security->get_csrf_hash();
	}
	# -----------------
	# CALLING OF VIEWS
	# -----------------
	public function index()
	{
		$this->adminlogin();
	}
	# ---------------------------------------------
	# This function calls the admin login interface
	# ---------------------------------------------
	public function adminlogin()
	{
		$_SESSION['sitemanagername']	=	"";
		$_SESSION['sitemanageraccess']	=	"AD";
		$this->data['csrf']  			= 	$this->csrf;
		$this->data['transcript']  		= 	$this->load->view('links/sitemanagerjs.php', '', TRUE);
		$this->load->view('sitemanager/login.php', $this->data);
	}
	# ------------------------------------------------ 
	# SECTION FOR CALLING BASIC TRANSACTION INTERFACES
	#------------------------------------------------- 
	public function sysdashboard()
	{
		if (isset($_SESSION['sitemanageraccess']) && $_SESSION['sitemanageraccess'] == 'AG') {
			$this->data['csrf']  			= 	$this->csrf;
			$this->data['transcript']  		= 	$this->load->view('links/sitemanagerjs.php', '', TRUE);
			$this->load->view('sitemanager/dashboard', $this->data);
		} else {
			redirect('sitemanager');
		}
	}
	public function loadallapplicants()
	{
		if (isset($_SESSION['sitemanageraccess']) && $_SESSION['sitemanageraccess'] == 'AG') {
			$this->data['csrf']  			= 	$this->csrf;
			$this->data['transcript']  		= 	$this->load->view('links/sitemanagerjs.php', '', TRUE);
			$this->load->view('sitemanager/applicants', $this->data);
		} else {
			redirect('sitemanager');
		}
	}

	# ----------------------
	# TRANSACTION WITH MODEL
	#-----------------------
	public function managerlogin()
	{
		$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
		if ($serverrequest == 'POST') {
			$this->form_validation->set_rules('username', 'User Name', 'required|min_length[2]|max_length[40]');
			if ($this->form_validation->run() == FALSE) {
				$message = validation_errors();
				$message = str_replace("<p>", "", $message);
				$message = str_replace("</p>", "", $message);
				$res = [
					'status' 	=> 0,
					'message'  	=> $message,
					'token'	   	=> $this->token
				];
				echo json_encode($res);
			} else {
				$result = $this->sman->managerlogin();
				echo $result;
			}
		} else {
			redirect('sitemanager');
		}
	}
	public function fetchallapplicants()
	{
		if (isset($_SESSION['sitemanageraccess']) && $_SESSION['sitemanageraccess'] == 'AG') {
			$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
			if ($serverrequest == 'GET') {
				$result = $this->sman->fetchallapplicants();
				echo $result;
			} else {
				$this->illegalcall();
			}
		} else {
			redirect('sitemanager');
		}
	}
	public function updateapplicantpassword()
	{
		if (isset($_SESSION['sitemanageraccess']) && $_SESSION['sitemanageraccess'] == 'AG') {
			$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
			if ($serverrequest == 'POST') {
				$result = $this->sman->updateapplicantpassword();
				echo $result;
			} else {
				$this->illegalcall();
			}
		} else {
			redirect('sitemanager');
		}
	}
	public function illegalcall()
	{
		echo "<div style='margin-left:40%;margin-top:120;color:red;'><h1>This is an illegal function call</h1></div>";
		exit;
	}
	#--------------- 
	# LOGOUT SECTION
	# -------------- 
	public function logout()
	{
		$_SESSION['sitemanageraccess'] = "";
		$_SESSION['sitemanageraccess'] = "AD";
		$this->session->sess_destroy();
		redirect('sitemanager');
	}
	// DORCAS MODULE
	##................................................
	// This function loads the non teaching eligibility page
	#.................................................
	public function loadnonteachingeligibility()
	{
		if (isset($_SESSION['sitemanageraccess']) && $_SESSION['sitemanageraccess'] == 'AG') {
			$this->data['csrf']  			= 	$this->csrf;
			$this->data['transcript']  		= 	$this->load->view('links/sitemanagerjs.php', '', TRUE);
			$this->load->view('sitemanager/nonteachingeligibility', $this->data);
		} else {
			redirect('sitemanager');
		}
	}
	// DORCAS MODULE
	##................................................
	// This function loads the non teaching eligibility page
	#.................................................
	public function loadestablishedpositions()
	{
		if (isset($_SESSION['sitemanageraccess']) && $_SESSION['sitemanageraccess'] == 'AG') {
			$this->data['csrf']  			= 	$this->csrf;
			$this->data['transcript']  		= 	$this->load->view('links/sitemanagerjs.php', '', TRUE);
			$this->load->view('sitemanager/establishedpositionsetup', $this->data);
		} else {
			redirect('sitemanager');
		}
	}
	##................................................
	// This function loads the non teaching eligibility page
	#.................................................
	public function loadpositionsetup()
	{
		if (isset($_SESSION['sitemanageraccess']) && $_SESSION['sitemanageraccess'] == 'AG') {
			$this->data['csrf']  			= 	$this->csrf;
			$this->data['transcript']  		= 	$this->load->view('links/sitemanagerjs.php', '', TRUE);
			$this->load->view('sitemanager/positionsetup', $this->data);
		} else {
			redirect('sitemanager');
		}
	}
	// DORCAS MODULE
	##................................................
	// This function calls the department from the model
	#.................................................
	public function fetchalldepartments()
	{
		$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
		if ($serverrequest == 'GET') {
			$result = $this->sman->fetchalldepartments();
			echo $result;
		}
	}
	// DORCAS MODULE
	##................................................
	// This function calls the positions based department from the model
	#.................................................
	public function fetchPositionsByDepartment()
	{
		$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
		if ($serverrequest == 'GET') {
			$department = $this->input->get('dept');
			$result = $this->sman->fetchPositionsByDepartment($department);
			echo $result;
		}
	}

	// Fetch Non-Teaching departments
	public function loadNonTeachingDepartments()
	{
		$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
		if ($serverrequest == 'GET') {
			$departments = $this->sman->fetchNonTeachingDepartments();
			echo $departments; // JSON to JS
		}
	}


	// DORCAS MODULE
	##................................................
	// This function calls the positions from the model
	#.................................................
	public function fetchallpositions()
	{
		$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
		if ($serverrequest == 'GET') {
			$result = $this->sman->fetchallpositions();
			echo $result;
		}
	}
	// DORCAS MODULE
	##................................................
	// This function calls the exambody from the model
	#.................................................
	public function fetcholeb()
	{
		$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
		if ($serverrequest == 'GET') {
			$result = $this->sman->fetcholeb();
			echo $result;
		}
	}
	// DORCAS MODULE
	##................................................
	// This function calls the olevel grades  from the model
	#.................................................
	public function fetcholevelgrade()
	{
		$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
		if ($serverrequest == 'GET') {
			$result = $this->sman->fetcholevelgrade();
			echo $result;
		}
	}
	// DORCAS MODULE
	##................................................
	// This function calls the tertiary qualifications from the model
	#.................................................
	public function fetchtertiary()
	{
		$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
		if ($serverrequest == 'GET') {
			$result = $this->sman->fetchtertiary();
			echo $result;
		}
	}
	// DORCAS MODULE
	##................................................
	// This function calls the passlevel from the model
	#.................................................
	public function fetchpasslevel()
	{
		$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
		if ($serverrequest == 'GET') {
			$result = $this->sman->fetchpasslevel();
			echo $result;
		}
	}
	// DORCAS MODULE
	##................................................
	// This function calls the Olevel subjects from the model
	#.................................................
	public function fetcholevelsubj()
	{
		$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
		if ($serverrequest == 'GET') {
			$result = $this->sman->fetcholevelsubj();
			echo $result;
		}
	}
	// DORCAS MODULE
	##................................................
	// This function calls the fetchadditionalrequirement from the model
	#.................................................
	public function fetchadditionalrequirement()
	{
		$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
		if ($serverrequest == 'GET') {
			$result = $this->sman->fetchadditionalrequirement();
			if (!empty($result)) {
				echo json_encode($result);
			} else {
				echo json_encode([]);
			}
		}
	}

	public function addnonacadeligsetup()
	{
		if (isset($_SESSION['sitemanageraccess']) && $_SESSION['sitemanageraccess'] == 'AG') {
			$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
			if ($serverrequest == 'POST') {
				$this->form_validation->set_rules('position', 'Available positions', 'required|min_length[2]|max_length[150]');
				$this->form_validation->set_rules('department', 'Available departments', 'required|min_length[2]|max_length[150]');
				$this->form_validation->set_rules('noofsubjects', 'examination bodies', 'required|min_length[1]');
				if ($this->form_validation->run() == FALSE) {
					$message = validation_errors();
					$message = str_replace("<p>", "", $message);
					$message = str_replace("</p>", "", $message);
					$response = [
						'status'   => 0,
						'message'  => $message,
						'token'	   => $this->token
					];
					echo json_encode($response);
				} else {
					$result = $this->sman->addnonacadeligsetup();
					echo ($result);
				}
			} else {
				echo "Invalid Function Call";
			}
		} else {
			echo "Access Denied";
		}
	}
	/**
	 * funtion to add position setup to db
	 */
	public function savepositionsetup()
	{
		$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
		if ($serverrequest == 'POST') {
			$this->form_validation->set_rules('department', 'Department', 'required|min_length[1]|max_length[2000]');
			if ($this->form_validation->run() == FALSE) {
				$message = validation_errors();
				$message = str_replace("<p>", "", $message);
				$message = str_replace("</p>", "", $message);
				$response = [
					'status' 	=> 	0,
					'message'  => $message,
					'token'	   => $this->token
				];
				echo json_encode($response);
			} else {
				$result = $this->sman->savepositionsetup();
				echo $result;
			}
		} else {
			echo "Invalid Function Call";
		}
	}

	/**
	 * funtion to get depaartment position setup to db
	 */

	public function getDepartmentPositions()
	{
		$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
		if ($serverrequest == 'POST') {
			$departmentId = $this->input->post('department');

			if (empty($departmentId)) {
				$response = [
					'status'  => 0,
					'message' => 'Department ID is required'
				];
				echo json_encode($response);
			} else {
				$result = $this->sman->getDepartmentPositions($departmentId);
				echo $result; // echo JSON returned by model
			}
		} else {
			echo json_encode([
				'status'  => 0,
				'message' => 'Invalid Function Call'
			]);
		}
	}



	/**
	 * Custom callback to validate at least one checkbox is selected
	 */
	public function check_positions($positions)
	{
		if (is_array($positions) && count(array_filter($positions)) > 0) {
			return TRUE;
		} else {
			$this->form_validation->set_message('check_positions', 'Please select at least one vacant position.');
			return FALSE;
		}
	}
	

	

	// JAYTECH MODULE
	##................................................
	public function loadfinalizedapplicants()
	{
		if (isset($_SESSION['sitemanageraccess']) && $_SESSION['sitemanageraccess'] == 'AG') {
			$this->data['csrf']  			= 	$this->csrf;
			$this->data['transcript']  		= 	$this->load->view('links/sitemanagerjs.php', '', TRUE);
			$this->load->view('sitemanager/finalizedapplicants', $this->data);
		} else {
			redirect('sitemanager');
		}
	}

	public function fetchfinalizedapplicantsbycategory()
	{
		if (isset($_SESSION['sitemanageraccess']) && $_SESSION['sitemanageraccess'] == 'AG') {
			$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
			if ($serverrequest == 'GET') {
				$result = $this->sman->fetchfinalizedapplicantsbycategory();
				echo $result;
			} else {
				$this->illegalcall();
			}
		} else {
			redirect('sitemanager');
		}
	}	

	public function exporttoword()
	{
		if (isset($_SESSION['sitemanageraccess']) && $_SESSION['sitemanageraccess'] == 'AG') {
			$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
			if ($serverrequest == 'POST') {
				$result = $this->sman->exporttoword();
				echo json_encode($result);
			} else {
				$this->illegalcall();
			}
		} else {
			redirect('sitemanager');
		}
	}	

	public function exporttoexcel()
	{
		if (isset($_SESSION['sitemanageraccess']) && $_SESSION['sitemanageraccess'] == 'AG') {
			$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
			if ($serverrequest == 'POST') {
				$result = $this->sman->exporttoexcel();
				echo json_encode($result);
			} else {
				$this->illegalcall();
			}
		} else {
			redirect('sitemanager');
		}
	}	

	public function exporttopdf(){
		if (isset($_SESSION['sitemanageraccess']) && $_SESSION['sitemanageraccess'] == 'AG') {
			$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
			if ($serverrequest == 'GET') {
				$this->data['finalized_applicants_record']  = $this->sman->exporttopdf();			
				$this->load->view('sitemanager/exporttopdf', $this->data);
			} else {
				$this->illegalcall();
			}
		}else{
			redirect('sitemanager');
		}	
	}

}
# End of Class

/* End of file welcome.php */
/* Location: ./application/controllers/welcome.php */
