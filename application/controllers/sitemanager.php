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





	#.................................................
	// DORCAS MODULE
	##................................................
	// ADVERTISED POSITIONS FUNCTION
	#.................................................
	// This function loads the Advertised Positions page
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

	//For NON-TEACHING
	public function fetchNonTeachingDepartments()
	{
		if ($_SERVER['REQUEST_METHOD'] === 'GET') {
			echo $this->sman->fetchDepartmentsByCategory('NON-TEACHING');
		}
	}

	//For ACADEMICS
	public function fetchAcademicDepartments()
	{
		if ($_SERVER['REQUEST_METHOD'] === 'GET') {
			echo $this->sman->fetchDepartmentsByCategory('ACADEMICS');
		}
	}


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

	// This function saves/update the Established Positions Setup
	#.................................................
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

	// This function gets the Department Established Positions
	#.................................................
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


	// This function gets all Advertised Positions to DataTable
	#.................................................
	public function fetchadvertisedpositions()
	{
		if (isset($_SESSION['sitemanageraccess']) && $_SESSION['sitemanageraccess'] == 'AG') {
			$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
			if ($serverrequest == 'GET') {
				$result = $this->sman->fetchadvertisedpositions();
				echo $result;
			}
		} else {
			redirect('sitemanager');
		}
	}


	##...............................................................................................

	##................................................
	//POSITIONS REQUIREMENT SETUP FUNCTIONS
	#.................................................


	// This function loads the Position Requirement page
	#.................................................
	public function loadpositionrequirement()
	{
		if (isset($_SESSION['sitemanageraccess']) && $_SESSION['sitemanageraccess'] == 'AG') {
			$this->data['csrf']  			= 	$this->csrf;
			$this->data['transcript']  		= 	$this->load->view('links/sitemanagerjs.php', '', TRUE);
			$this->load->view('sitemanager/positionrequirement', $this->data);
		} else {
			redirect('sitemanager');
		}
	}

	// This function calls the positions based department from the model
	#.................................................
	public function getDepartmentPositionsforPositionRequirement()
	{
		$serverrequest = strtoupper($_SERVER['REQUEST_METHOD']);
		if ($serverrequest == 'POST') {
			$departmentCode = $this->input->post('department');

			if (empty($departmentCode)) {
				$response = [
					'status'  => 0,
					'message' => 'Department is required',
					'positions' => []
				];
				echo json_encode($response);
			} else {
				$result = $this->sman->fetchPositionsByDepartment($departmentCode);
				echo $result; // echo JSON returned by model
			}
		} else {
			echo json_encode([
				'status' => 0,
				'message' => 'Invalid Function Call',
				'positions' => []
			]);
		}
	}


	// This function gets the Advertised Positions Code and Domiciled Department
	#.................................................
	public function getPositionsCodeDomiciledDept()
	{
		// Ensure this is a POST request
		if ($_SERVER['REQUEST_METHOD'] === 'POST') {
			$positionCode = $this->input->post('positions');
			if (empty($positionCode)) {
				// Return error if no position selected
				echo json_encode([
					'status'  => 0,
					'message' => 'Position ID is required'
				]);
				return;
			}

			// Call model method which returns JSON
			$result = $this->sman->getPositionsCodeDomiciledDept($positionCode);
			echo $result; // directly echo JSON from model

		} else {
			// Invalid request method
			echo json_encode([
				'status'  => 0,
				'message' => 'Invalid Function Call'
			]);
		}
	}

	##................................................
	// This function calls the professional certificate from the model
	#.................................................
	public function fetchprofessionalcert()
	{
		$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
		if ($serverrequest == 'GET') {
			$result = $this->sman->fetchprofessionalcert();
			echo $result;
		}
	}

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

	##................................................
	// This function calls the jssce grades  from the model
	#.................................................
	public function fetchjsscegrade()
	{
		$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
		if ($serverrequest == 'GET') {
			$result = $this->sman->fetchjsscegrade();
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

	##................................................
	// POSITIONS REQUIREMENT FUNCTION
	#.................................................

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


	public function savepositionreqsetup()
	{
		if (isset($_SESSION['sitemanageraccess']) && $_SESSION['sitemanageraccess'] == 'AG') {
			$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
			if ($serverrequest == 'POST') {
				$this->form_validation->set_rules('position', 'Available positions', 'required|min_length[2]|max_length[150]');
				$this->form_validation->set_rules('department', 'Available departments', 'required|min_length[2]|max_length[150]');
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
					$result = $this->sman->addpositionreqsetup();
					echo ($result);
				}
			} else {
				echo "Invalid Function Call";
			}
		} else {
			echo "Access Denied";
		}
	}

	public function pushjssce()
	{
		if (isset($_SESSION['sitemanageraccess']) && $_SESSION['sitemanageraccess'] == 'AG') {
			$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
			if ($serverrequest == 'POST') {
				$this->form_validation->set_rules('noofsubjects', 'No of Subjects', 'required');
				$this->form_validation->set_rules('sub1', 'Subject 1', 'required');
				$this->form_validation->set_rules('sub2', 'Subject 2', 'required');
				$this->form_validation->set_rules('mplevel1', 'Minimum Pass Level 1', 'required');
				$this->form_validation->set_rules('mplevel2', 'Minimum Pass Level 2', 'required');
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
					$result = $this->sman->pushjssce();
					echo ($result);
				}
			} else {
				echo "Invalid Function Call";
			}
		} else {
			echo "Access Denied";
		}
	}
	public function pushssce()
	{
		if (isset($_SESSION['sitemanageraccess']) && $_SESSION['sitemanageraccess'] == 'AG') {
			$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
			if ($serverrequest == 'POST') {
				$this->form_validation->set_rules('noofsitting', 'No of Sittings', 'required');
				$this->form_validation->set_rules('noofsubject', 'No of Subjects', 'required');
				$this->form_validation->set_rules('olevelsub1', 'Subject 1', 'required');
				$this->form_validation->set_rules('olevelsub2', 'Subject 2', 'required');
				$this->form_validation->set_rules('plevel1', 'Minimum Pass Level 1', 'required');
				$this->form_validation->set_rules('plevel2', 'Minimum Pass Level 2', 'required');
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
					$result = $this->sman->pushssce();
					echo ($result);
				}
			} else {
				echo "Invalid Function Call";
			}
		} else {
			echo "Access Denied";
		}
	}
	public function pushtertiary()
	{
		if (isset($_SESSION['sitemanageraccess']) && $_SESSION['sitemanageraccess'] == 'AG') {
			$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
			if ($serverrequest == 'POST') {
				$this->form_validation->set_rules('tertiary1', 'Tertiary1', 'required');
				$this->form_validation->set_rules('tertiaryplevel1', 'Minimum Pass Level 1', 'required');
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
					$result = $this->sman->pushtertiary();
					echo ($result);
				}
			} else {
				echo "Invalid Function Call";
			}
		} else {
			echo "Access Denied";
		}
	}
	public function pushcertification()
	{
		if (isset($_SESSION['sitemanageraccess']) && $_SESSION['sitemanageraccess'] == 'AG') {
			$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
			if ($serverrequest == 'POST') {
				$this->form_validation->set_rules('certification', 'Certification', 'required');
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
					$result = $this->sman->pushcertification();
					echo ($result);
				}
			} else {
				echo "Invalid Function Call";
			}
		} else {
			echo "Access Denied";
		}
	}
	// public function pushaddrequirement()
	// {
	// 	if (isset($_SESSION['sitemanageraccess']) && $_SESSION['sitemanageraccess'] == 'AG') {
	// 		$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
	// 		if ($serverrequest == 'POST') {
	// 			$this->form_validation->set_rules('adrequirementContainer', 'Additional requirement', 'required');
	// 			if ($this->form_validation->run() == FALSE) {
	// 				$message = validation_errors();
	// 				$message = str_replace("<p>", "", $message);
	// 				$message = str_replace("</p>", "", $message);
	// 				$response = [
	// 					'status'   => 0,
	// 					'message'  => $message,
	// 					'token'	   => $this->token
	// 				];
	// 				echo json_encode($response);
	// 			} else {
	// 				$result = $this->sman->pushaddrequirement();
	// 				echo ($result);
	// 			}
	// 		} else {
	// 			echo "Invalid Function Call";
	// 		}
	// 	} else {
	// 		echo "Access Denied";
	// 	}
	// }

	public function pushaddrequirement()
	{
		if (isset($_SESSION['sitemanageraccess']) && $_SESSION['sitemanageraccess'] == 'AG') {
			$serverrequest = strtoupper($_SERVER['REQUEST_METHOD']);
			if ($serverrequest == 'POST') {
				// Initialize checked flag
				$checked = 0;
				// Loop through POST keys to see if at least one checkbox is checked
				foreach (array_keys($_POST) as $key) {
					if (strpos($key, "addrec") === 0) {
						$checked = 1;
						break;
					}
				}
				// If no checkbox is checked
				if ($checked == 0) {
					$response = [
						'status'  => 0,
						'message' => "Please select at least one additional requirement",
						'token'   => $this->token
					];
					echo json_encode($response);
					return;
				}

				// Otherwise continue saving
				$result = $this->sman->pushaddrequirement();
				echo ($result);
			} else {
				echo "Invalid Function Call";
			}
		} else {
			echo "Access Denied";
		}
	}

	// This function gets all Advertised Positions to DataTable
	#.................................................
	public function fetcheligibilitystatus()
	{
		// Check session access
		if (isset($_SESSION['sitemanageraccess']) && $_SESSION['sitemanageraccess'] == 'AG') {
			$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
			// Only allow GET
			if ($serverrequest == 'GET') {
				// Get department and position from GET parameters (optional)
				$departmentCode = $this->input->get('department');
				$positionCode   = $this->input->get('position');

				// Optional: validate inputs
				if (empty($departmentCode) || empty($positionCode)) {
					echo json_encode([
						'aaData' => [],
						'status' => 0,
						'message' => 'Department or Position not selected'
					]);
					return;
				}
				// Call model with filters
				$result = $this->sman->fetcheligibilitystatus($departmentCode, $positionCode);
				echo $result;
			}
		} else {
			redirect('sitemanager');
		}
	}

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


		# -------------------------------------------
		#@@@@@@@@@@ OBAZI'S SECTION @@@@@@@@@@@@@@@@#
		# -------------------------------------------

		# Insert or Update Regime
		public function regimeview(){
			if (isset($_SESSION['sitemanageraccess']) && $_SESSION['sitemanageraccess']=='AG'){
				$this->data['csrf']  			= 	$this->csrf;
				$this->data['transcript']  		= 	$this->load->view('links/sitemanagerjs.php', '', TRUE);
				$this->load->view('sitemanager/addregimeview', $this->data);
			}else{
				redirect('sitemanager');	
			}			
		}

		public function fetchalldepartments2()
		{
			$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
			if ($serverrequest == 'GET') {
				$result = $this->sman->fetchalldepartments2();
				echo $result;
			}
		}


		# ADD/UPDATE regime
		public function adminaddregime(){
			$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
			if ($serverrequest =='POST'){			
				$this->form_validation->set_rules('regimeyear', 'Regime year', 'required|min_length[2]|max_length[50]');
				// $this->form_validation->set_rules('accphoneno1', 'Phone Number', 'required|min_length[11]|max_length[20]');
				// $this->form_validation->set_rules('accsurname', 'Surname', 'required|alpha_numeric_spaces|min_length[2]|max_length[80]');
				// $this->form_validation->set_rules('accothernames', 'Othernames', 'required|alpha_numeric_spaces|min_length[2]|max_length[80]');
				// $this->form_validation->set_rules('accpassword1', 'Password', 'required|min_length[2]|max_length[25]');
				// $this->form_validation->set_rules('accpassword2', 'Password Confirmation', 'required|min_length[2]|max_length[25]');
				if ($this->form_validation->run() == FALSE)	{
					$message = validation_errors();
					$message = str_replace("<p>","",$message);
					$message = str_replace("</p>","",$message);
					$response =[
						'status' 	=> 	0,
						'message'  => $message,
						'token'	   => $this->token
					];
					echo json_encode($response);
				}else{
					$result = $this->sman->adminaddregime();
					echo $result;
				}	
			}else{
				echo "Invalid Function Call";
			}
		}
		# Fetching regime table
		public function adminregimetable(){
			$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
			if ($serverrequest =='GET'){			
				$result = $this->sman->adminregimetable();
				echo $result;
			}				
		}
		# Close regime table
		public function closethisregime(){
			if ($_SERVER['REQUEST_METHOD'] === 'POST') {
				$result = $this->sman->closethisregime();
				echo $result;
			}
		}
		# Reopen regime table
		public function reopenthisregime(){
			if ($_SERVER['REQUEST_METHOD'] === 'POST') {
				$result = $this->sman->reopenthisregime();
				echo $result;
			}
		}




		
		# Insert or Update Regime
		public function establishedpositionsview(){
			if (isset($_SESSION['sitemanageraccess']) && $_SESSION['sitemanageraccess']=='AG'){
				$this->data['csrf']  			= 	$this->csrf;
				$this->data['transcript']  		= 	$this->load->view('links/sitemanagerjs.php', '', TRUE);
				$this->load->view('sitemanager/addestablishedpositionsview', $this->data);
			}else{
				redirect('sitemanager');	
			}			
		}
		# Load all subjects
		public function getallsubjects(){
			if (isset($_SESSION['sitemanageraccess']) && $_SESSION['sitemanageraccess']=='AG'){
				$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
				if ($serverrequest =='GET'){			
					$result = $this->sman->getallsubjects();
					echo $result;
				}else{
					$this->illegalcall();
				}
			}else{
				redirect('sitemanager');	
			}
		}
		# Load tertiarygrade 
		public function fetchalltertiarygrade(){
			$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
			if ($serverrequest =='GET'){			
				$result = $this->sman->fetchalltertiarygrade();
				echo $result;
			}
		}
		# Load tertiarygradelevels   
		public function fetchalltertiarygradelevels(){
			$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
			if ($serverrequest =='GET'){			
				$result = $this->sman->fetchalltertiarygradelevels();
				echo $result;
			}
		}
		# ADD/UPDATE Established Position
		public function adminestablishedpositions(){
			$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
			if ($serverrequest =='POST'){			
				$this->form_validation->set_rules('establishedpositioncode', 'Position Code', 'required|min_length[2]|max_length[50]');
				// $this->form_validation->set_rules('accphoneno1', 'Phone Number', 'required|min_length[11]|max_length[20]');
				// $this->form_validation->set_rules('accsurname', 'Surname', 'required|alpha_numeric_spaces|min_length[2]|max_length[80]');
				// $this->form_validation->set_rules('accothernames', 'Othernames', 'required|alpha_numeric_spaces|min_length[2]|max_length[80]');
				// $this->form_validation->set_rules('accpassword1', 'Password', 'required|min_length[2]|max_length[25]');
				// $this->form_validation->set_rules('accpassword2', 'Password Confirmation', 'required|min_length[2]|max_length[25]');
				if ($this->form_validation->run() == FALSE)	{
					$message = validation_errors();
					$message = str_replace("<p>","",$message);
					$message = str_replace("</p>","",$message);
					$response =[
						'status' 	=> 	0,
						'message'  => $message,
						'token'	   => $this->token
					];
					echo json_encode($response);
				}else{
					$result = $this->sman->adminestablishedpositions();
					echo $result;
				}	
			}else{
				echo "Invalid Function Call";
			}
		}
		# Fetching regime table
		public function adminestablishedpositiontable(){
			$serverrequest  = strtoupper($_SERVER['REQUEST_METHOD']);
			if ($serverrequest =='GET'){			
				$result = $this->sman->adminestablishedpositiontable();
				echo $result;
			}				
		}

		
}
# End of Class
/* End of file welcome.php */
/* Location: ./application/controllers/welcome.php */
