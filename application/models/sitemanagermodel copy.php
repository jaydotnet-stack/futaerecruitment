<?php
error_reporting(0);
session_start();

class Sitemanagermodel extends CI_Model
{
	protected $token;
	protected $trandatefull;
	protected $trandate;
	protected $applicationstatus;

	# This is a constructor. It is invoked each time this class is called
	# -------------------------------------------------------------------	
	public function __construct()
	{
		parent::__construct();
		$this->token 			=	$this->security->get_csrf_hash();
		$this->trandatefull 	= 	date("l jS \of F Y h:i:s A");
		$this->trandate 		= 	date("Y-m-d");
		$sqlstr = "SELECT * FROM utilities WHERE id>=? LIMIT 1";
		$query  = $this->db->query($sqlstr, [1]);
		if ($query->num_rows() == 1) {
			$this->applicationstatus = trim($query->row(0)->applicationstatus);
		}
	}

	# System Administrator Authenticator
	# ----------------------------------
	public function managerlogin()
	{
		$_SESSION['sitemanagername']	 =	"";
		$_SESSION['sitemanageraccess']	 =	"AD";
		$_SESSION['sitemanagercategory'] =	"";

		extract($_POST);

		$username	=	trim(strtoupper($username));
		$userpwd    =	trim($password);
		$userpwd	=	SHA1($userpwd);
		$query = $this->db->get_where('admin_users', array('adminusername' => $username));
		if ($query->num_rows() == 1) {
			# Get the database Password
			# --------------------------
			$dbpassword = trim($query->row(0)->adminaccess);
			if ($dbpassword == $userpwd) {
				$_SESSION['sitemanagername']		=	$username;
				$_SESSION['sitemanageraccess']		=	"AG";
				$_SESSION['sitemanagercategory'] 	=	trim($query->row(0)->admincategory);
				$res = [
					'status' 	=> 	1,
					'token'	   	=> 	$this->token,
					'message'	=>	'Logged in Successfully'
				];
			} else {
				$res = [
					'status' 	=> 	0,
					'token'	   	=> 	$this->token,
					'message'	=>	'Wrong Password'
				];
			}
		} else {
			$res = [
				'status' 	=> 	0,
				'token'	   	=> 	$this->token,
				'message'	=>	'Wrong User Name'
			];
		}
		return json_encode($res);
	}
	public function updateapplicantpassword()
	{
		extract($_POST);
		$apparr  = explode("~", $appinforef);
		$phoneno = trim($apparr[0]);
		$appno   = $apparr[1];
		$sqlstr  = "SELECT * FROM applicantaccount WHERE applicationno=? or phoneno1=?";
		$query   = $this->db->query($sqlstr, [$appno, $phoneno]);
		if ($query->num_rows() == 1) {
			$password  = sha1(md5(trim($phoneno)));
			$sqlstr    = "UPDATE applicantaccount SET password=? WHERE applicationno=? or phoneno1=?";
			$this->db->query($sqlstr, [$password, $appno, $phoneno]);
			$res = [
				'status' 	=> 	1,
				'token'	   	=> 	$this->token,
				'message'	=>	'Great! Password Successfully Reset to the Applicant GSM Number'
			];
		} else {
			$res = [
				'status' 	=> 	0,
				'token'	   	=> 	$this->token,
				'message'	=>	'Record not found will the detail specified'
			];
		}
		return json_encode($res);
	}

	# -------------------------------
	# Fetching Records into DataTable
	# -------------------------------
	public function fetchallapplicants()
	{
		$sqlstr = "SELECT applicationno,gsmnumber,surname,othernames,applicationpost,department,applicantcategory,finalapplication FROM applicantbiodata ORDER BY surname ASC,othernames ASC";
		$query = $this->db->query($sqlstr);
		$sOutput = '{';
		$sOutput .= '"aaData": [ ';
		if ($query->num_rows() > 0) {
			$sno = 0;
			foreach ($query->result() as $tr) {

				if ($tr->finalapplication == 1) {
					$status = "Completed";
				} else {
					$status = "On-going";
				}
				if (trim($tr->surname) != '') {
					$sno++;
					$searchstr  = trim($tr->applicantcategory) . "~" . trim($tr->applicationno);
					$appnum     = trim($tr->applicationno);
					$pwdinfo    = trim($tr->gsmnumber) . "~" . trim($tr->applicationno);
					$fullname   = trim($tr->surname) . " " . trim(ucwords(strtolower($tr->othernames)));
					$position   = trim(ucwords(strtolower($tr->applicationpost)));
					$department = trim(ucwords(strtolower($tr->department)));
					$button1    = "<button type='button' class='btn blue' value='" . $searchstr . "' onclick='showappdetails(this.value)'>Show</button>";
					$button2    = "<button type='button' class='btn blue' value='" . $searchstr . "' onclick='oralresult(this.value)'>Oral Result</button>";
					$button3    = "<button type='button' class='btn purple' value='" . $pwdinfo . "' onclick='resetapppswd(this.value)'>Reset Password</button>";
					if ($_SESSION['sitemanagercategory'] == 'SUPER ADMIN') {
						$button	  = $button1 . " " . $button2 . ' ' . $button3;
					} else {
						$button	  = $button1;
					}
					$button	  = "<center>$button</center>";
					$status	  = "<center>$status</center>";
					$sOutput .= "[";
					$sOutput .= '"' . $sno . '",';
					$sOutput .= '"' . $fullname . '",';
					$sOutput .= '"' . $appnum . '",';
					$sOutput .= '"' . $position . '",';
					$sOutput .= '"' . $department . '",';
					$sOutput .= '"' . $status . '",';
					$sOutput .= '"' . $button . '",';
					$sOutput = substr_replace($sOutput, "", -1);
					$sOutput .= "],";
				}
			}
		}
		$sOutput = substr_replace($sOutput, "", -1);
		$sOutput .= '] }';
		return $sOutput;
	}





	// DORCAS MODULE
	##................................................
	// This fetches all departments from the db
	#.................................................
	public function fetchalldepartments()
	{
		$query = $this->db->order_by('courseofstudyname', 'ASC')->get('frs_courseofstudy');
		if ($query->num_rows() > 0) {
			foreach ($query->result() as $row) {
				$mdata[] = $row;
			}
			return json_encode($mdata);
		} else {
			return 0;
		}
	}

	// DORCAS MODULE
	##................................................
	// This fetches all positions from the db
	#.................................................
	# Fetching POSTIONS for select options (for position setup)
	public function fetchallpositions()
	{
		$query = $this->db->query('SELECT id, description, category  FROM positions ORDER BY description ASC');
		$result = $query->result();
		if (count($result) > 0) {
			return json_encode($result);
		} else {
			return [];
		}
	}

	// DORCAS MODULE
	##................................................
	// This fetches all positions based on category and department from the db
	#.................................................
	// In your model

	// Fetch Non-Teaching departments
	public function fetchNonTeachingDepartments()
	{
		$this->db->select('positionsetupdepartment');
		$this->db->where('positionsetupcategory', 'NON-TEACHING'); // case-insensitive
		$query = $this->db->get('fer_positionsetup');

		$departments = [];
		if ($query->num_rows() > 0) {
			foreach ($query->result() as $row) {
				$departments[] = ['name' => trim($row->positionsetupdepartment)];
			}
		}
		return json_encode($departments);
	}

	// Fetch positions for a given Non-Teaching department
	public function fetchPositionsByDepartment($department)
	{
		if (!$department) return json_encode([]);
		$this->db->where('positionsetupcategory', 'NON-TEACHING'); // Only Non-Teaching
		$this->db->where('positionsetupdepartment', $department);
		$query = $this->db->get('fer_positionsetup');

		$positions = [];
		if ($query->num_rows() > 0) {
			foreach ($query->result() as $row) {
				// Split positions by pipe '|' and trim spaces
				$splitPositions = explode('|', $row->positions);
				foreach ($splitPositions as $pos) {
					$positions[] = ['description' => trim($pos)];
				}
			}
		}
		return json_encode($positions);
	}


	// DORCAS MODULE
	##................................................
	// This fetches exam body from the db
	#.................................................
	public function fetcholeb()
	{
		$query = $this->db->order_by('olevelexambody', 'ASC')->get('olevelexaminationbody');
		if ($query->num_rows() > 0) {
			foreach ($query->result() as $row) {
				$mdata[] = $row;
			}
			return json_encode($mdata);
		} else {
			return 0;
		}
	}

	// DORCAS MODULE
	##................................................
	// This fetches olevel grades from the db
	#.................................................
	public function fetcholevelgrade()
	{
		$query = $this->db->order_by('grade', 'ASC')->get('fer_gradesetup');
		if ($query->num_rows() > 0) {
			foreach ($query->result() as $row) {
				$mdata[] = $row;
			}
			return json_encode($mdata);
		} else {
			return 0;
		}
	}

	//  DORCAS MODULE
	##................................................
	// This fetches tertiary qualification from the db
	#.................................................
	public function fetchtertiary()
	{
		$query = $this->db->order_by('tertiaryqualification', 'ASC')->get('tertiary');
		if ($query->num_rows() > 0) {
			foreach ($query->result() as $row) {
				$mdata[] = $row;
			}
			return json_encode($mdata);
		} else {
			return 0;
		}
	}

	//  DORCAS MODULE
	##................................................
	// This fetches pass level from the db
	#.................................................
	public function fetchpasslevel()
	{
		$query = $this->db->order_by('passlevel', 'ASC')->get('tertiarypasslevel');
		if ($query->num_rows() > 0) {
			foreach ($query->result() as $row) {
				$mdata[] = $row;
			}
			return json_encode($mdata);
		} else {
			return 0;
		}
	}
	//  DORCAS MODULE
	##................................................
	// This fetches Olevel subjects from the db
	#.................................................
	public function fetcholevelsubj()
	{
		$query = $this->db->order_by('subjects', 'ASC')->get('olevelsubjects');
		if ($query->num_rows() > 0) {
			foreach ($query->result() as $row) {
				$mdata[] = $row;
			}
			return json_encode($mdata);
		} else {
			return 0;
		}
	}
	//  DORCAS MODULE
	##................................................
	// This fetches additional requirements from the db
	#.................................................
	public function fetchadditionalrequirement()
	{
		$query = $this->db->order_by('additionalrequirement', 'ASC')->get('fer_additionalrequirements');
		if ($query->num_rows() > 0) {
			return $query->result();  // return as an object array
		} else {
			return [];
		}
	}


	public function addnonacadeligsetup()
	{
		extract($_POST);
		$schoolcerteligibility = "$sub1-$plevel1, $sub2-$plevel2";
		$tertiaryeligibility   = "$tertiary1-$tertiaryplevel1, $tertiary2-$tertiaryplevel2";
		$dataPush = [
			'deparmenteligibility'		 	 	 =>	$department,
			'positionseligibility'			 	 =>	$position,
			'noofsittingseligibility'		 	 =>	$nositting,
			'noofsubjectseligibility'			 =>	$noofsubjects,
			'schoolcerteligibility'		 	 	 =>	$schoolcerteligibility,
			'tertiaryeligibility'				 =>	$tertiaryeligibility,
			'workexperienceeligibility'		     =>	$workexp,
			'nysceligibility'		 			 =>	$nysc,
			'membershipeligibility'		 	     =>	$membership,
			'computerliteracyeligibility'		 =>	$cliteracy,
			'driverlicenceeligibility'			 =>	$dlicence
			// 'additionalrequirementseligibility'	 =>	$addreq
		];
		$this->db->trans_begin(); //Activate transaction 	
		try {

			$this->db->insert('eligibilityrequirements', $dataPush);
		} catch (Exception $e) {
			$this->db->trans_rollback();
			$response = [
				'token'	   	=> 	$this->token,
				'status' 	=> 	0,
				'message'	=>	'Error while trying to save your record'
			];
			return json_encode($response);
			exit;
		}
		if ($this->db->trans_status() == FALSE) {
			//Abort transaction
			//-----------------
			$this->db->trans_rollback();
			$response = [
				'token'	   	=> 	$this->token,
				'status' 	=> 	0,
				'message'	=>	'Save Transaction Aborted'
			];
			return json_encode($response);
			exit;
		} else {
			//Commit Transaction
			//------------------
			$this->db->trans_commit();
			$response = [
				'token'	   	=> 	$this->token,
				'status' 	=> 	1,
				'message'	=>	'Great! Record Successfully Saved/Updated'
			];
			return json_encode($response);
		}
		$this->db->trans_complete();
	}




	// public function savepositionsetup()
	// {
	// 	extract($_POST); // $department and $positions[] array expected

	// 	if (!isset($positions) || empty($positions)) {
	// 		$response = [
	// 			'token'   => $this->token,
	// 			'status'  => 0,
	// 			'message' => 'No positions selected'
	// 		];
	// 		return json_encode($response);
	// 	}

	// 	// Check if the department already has positions assigned
	// 	$this->db->where('courseofstudyid', $department);
	// 	$existing = $this->db->get('fer_positionsetup')->num_rows();

	// 	if ($existing > 0) {
	// 		$response = [
	// 			'token'   => $this->token,
	// 			'status'  => 0,
	// 			'message' => 'This department has already been assigned positions. Duplicate submission not allowed.'
	// 		];
	// 		return json_encode($response);
	// 	}

	// 	$this->db->trans_begin(); // Start transaction

	// 	try {
	// 		foreach ($positions as $pos_id) {
	// 			$dataPush = [
	// 				'courseofstudyid' => $department,  // department id
	// 				'id'              => $pos_id       // position id
	// 			];
	// 			$this->db->insert('fer_positionsetup', $dataPush);
	// 		}
	// 	} catch (Exception $e) {
	// 		$this->db->trans_rollback();
	// 		$response = [
	// 			'token'   => $this->token,
	// 			'status'  => 0,
	// 			'message' => 'Error while trying to save your record'
	// 		];
	// 		return json_encode($response);
	// 		exit;
	// 	}

	// 	if ($this->db->trans_status() === FALSE) {
	// 		$this->db->trans_rollback();
	// 		$response = [
	// 			'token'   => $this->token,
	// 			'status'  => 0,
	// 			'message' => 'Save Transaction Aborted'
	// 		];
	// 		return json_encode($response);
	// 		exit;
	// 	} else {
	// 		$this->db->trans_commit();
	// 		$response = [
	// 			'token'   => $this->token,
	// 			'status'  => 1,
	// 			'message' => 'Great! Record Successfully Saved/Updated'
	// 		];
	// 		return json_encode($response);
	// 	}
	// }
	public function savepositionsetup()
	{
		extract($_POST); // expects $department and $positions[] array

		if (!isset($positions) || empty($positions)) {
			$response = [
				'token'   => $this->token,
				'status'  => 0,
				'message' => 'No positions selected'
			];
			return json_encode($response);
		}

		$this->db->trans_begin(); // Start transaction

		try {
			// Step 1: Check if the department already exists
			$this->db->where('courseofstudyid', $department);
			$existing = $this->db->get('fer_positionsetup')->num_rows();

			if ($existing > 0) {
				// 🔄 Department exists → delete old entries first
				$this->db->where('courseofstudyid', $department);
				$this->db->delete('fer_positionsetup');
			}

			// Step 2: Insert the new positions
			foreach ($positions as $pos_id) {
				$dataPush = [
					'courseofstudyid' => $department, // department id
					'id'              => $pos_id      // position id
				];
				$this->db->insert('fer_positionsetup', $dataPush);
			}
		} catch (Exception $e) {
			$this->db->trans_rollback();
			$response = [
				'token'   => $this->token,
				'status'  => 0,
				'message' => 'Error while trying to save or update your record'
			];
			return json_encode($response);
		}

		// Step 3: Transaction check
		if ($this->db->trans_status() === FALSE) {
			$this->db->trans_rollback();
			$response = [
				'token'   => $this->token,
				'status'  => 0,
				'message' => 'Save Transaction Aborted'
			];
			return json_encode($response);
		} else {
			$this->db->trans_commit();

			// Choose message dynamically
			if ($existing > 0) {
				$msg = 'Great! Record Successfully Updated';
			} else {
				$msg = 'Great! Record Successfully Saved';
			}
			$response = [
				'token'   => $this->token,
				'status'  => 1,
				'message' => $msg
			];
			return json_encode($response);
		}
	}


	public function getDepartmentPositions($departmentId)
	{
		$departmentId = $this->input->post('department');
		$this->db->select('id'); // Only need position IDs to pre-check
		$this->db->from('fer_positionsetup');
		$this->db->where('courseofstudyid', $departmentId);
		$query = $this->db->get();

		$positions = [];
		foreach ($query->result() as $row) {
			$positions[] = $row->id;
		}

		// Return JSON string (conventional)
		$response = [
			'status'    => 1,
			'positions' => $positions
		];
		return json_encode($response);
	}



	

	// JAYTECH MODULE
	##................................................	
	# -------------------------------
	# Fetching Records into DataTable
	# -------------------------------
	public function fetchfinalizedapplicantsbycategory()
	{
		$category = $this->input->get('applicants_category');
		if ($category == "") {
            $sOutput = '{"aaData": []} ';
			return $sOutput;
			exit;
		}

		$sqlstr = "SELECT applicationno,gsmnumber,surname,othernames,gender, dob, stateoforigin, applicationpost,department,applicantcategory,finalapplication FROM applicantbiodata WHERE applicantcategory=? AND finalapplication=? ORDER BY surname ASC,othernames ASC";
		$query   = $this->db->query($sqlstr, [$category, 1]);
		$sOutput = '{';
		$sOutput .= '"aaData": [ ';
		if ($query->num_rows() > 0) {
			$sno = 0;
			foreach ($query->result() as $tr) {
				if (trim($tr->surname) != '') {
					$sno++;
					$searchstr  = trim($tr->applicantcategory) . "~" . trim($tr->applicationno);
					$appnum     = trim($tr->applicationno);
					$pwdinfo    = trim($tr->gsmnumber) . "~" . trim($tr->applicationno);
					$fullname   = trim($tr->surname) . " " . trim(ucwords(strtolower($tr->othernames)));
					$gender   = trim(ucwords(strtolower($tr->gender)));
					$dob   = trim($tr->dob);
					$stateoforigin   = trim(ucwords(strtolower($tr->stateoforigin)));
					$position   = trim(ucwords(strtolower($tr->applicationpost)));
					$department = trim(ucwords(strtolower($tr->department)));
					$button1    = "<button type='button' class='btn blue' value='" . $searchstr . "' onclick='showappdetails(this.value)'>Show</button>";
					$button2    = "<button type='button' class='btn red disabled' value='" . $pwdinfo . "' onclick='deleteapp(this.value)'>Delete</button>";
					if ($_SESSION['sitemanagercategory'] == 'SUPER ADMIN') {
						$button	  = $button1 . " " . $button2;
					} else {
						$button	  = $button1;
					}
					$button	  = "<center>$button</center>";
					$sOutput .= "[";
					$sOutput .= '"' . $sno . '",';
					$sOutput .= '"' . $appnum . '",';
					$sOutput .= '"' . $fullname . '",';
					$sOutput .= '"' . $gender . '",';
					$sOutput .= '"' . $dob . '",';
					$sOutput .= '"' . $stateoforigin . '",';
					$sOutput .= '"' . $position . '",';
					$sOutput .= '"' . $department . '",';
					$sOutput .= '"' . $button . '",';
					$sOutput = substr_replace($sOutput, "", -1);
					$sOutput .= "],";
				}
			}
		}
		$sOutput = substr_replace($sOutput, "", -1);
		$sOutput .= '] }';
		return $sOutput;
	}	

	public function exporttoword()
	{
		$category = $this->input->post('category');
		// $this->db->select('*'); // Only need position IDs to pre-check
		// $this->db->from('applicantbiodata');
		// $this->db->where(['applicantcategory' => $category, 'finalapplication' => 1]);


		$sqlstr = "SELECT applicationno,gsmnumber,surname,othernames,gender, dob, stateoforigin, applicationpost,department,applicantcategory,finalapplication FROM applicantbiodata WHERE applicantcategory=? AND finalapplication=? ORDER BY surname ASC,othernames ASC";
		$query   = $this->db->query($sqlstr, [$category, 1]);
		if ($query->num_rows() > 0) {
			return $query->result();
		}else{
			return 0;
		}

	}	

	public function exporttoexcel()
	{
		$category = $this->input->post('category');
		$sqlstr = "SELECT applicationno,gsmnumber,surname,othernames,gender, dob, stateoforigin, applicationpost,department,applicantcategory,finalapplication FROM applicantbiodata WHERE applicantcategory=? AND finalapplication=? ORDER BY surname ASC,othernames ASC";
		$query   = $this->db->query($sqlstr, [$category, 1]);
		if ($query->num_rows() > 0) {
			return $query->result();
		}else{
			return 0;
		}
	}	

	public function exporttopdf()
	{
		$category = $this->input->get('category');
		$sqlstr = "SELECT applicationno,gsmnumber,surname,othernames,gender, dob, stateoforigin, applicationpost,department,applicantcategory,finalapplication FROM applicantbiodata WHERE applicantcategory=? AND finalapplication=? ORDER BY surname ASC,othernames ASC";
		$query   = $this->db->query($sqlstr, [$category, 1]);
		if ($query->num_rows() > 0) {
			return $query->result();
		}else{
			return 0;
		}
	}	
}
