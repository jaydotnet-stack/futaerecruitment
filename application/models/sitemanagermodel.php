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
					$button2    = "<button type='button' class='btn purple' value='" . $pwdinfo . "' onclick='resetapppswd(this.value)'>Reset Password</button>";
					if ($_SESSION['sitemanagercategory'] == 'SUPER ADMIN') {
						$button	  = $button1 . " " . $button2;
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




	#.................................................
	// DORCAS MODULE
	##................................................

	// ADVERTISED POSITIONS FUNCTION
	#.................................................
	// This fetches all departments from the db to Advertised Position module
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

	//To Fetch departments based on categories (ACADEMIC and NON-TEACHING)
	public function fetchDepartmentsByCategory($category)
{
    $query = $this->db
        ->where('courseofstudycategory', $category)
        ->order_by('courseofstudyname', 'ASC')
        ->get('frs_courseofstudy');

    if ($query->num_rows() > 0) {
        return json_encode($query->result());
    }
    return 0;
}


	#.................................................
	# This fetches all Established Positions from the db to the Advertised Position module
	#.................................................
	public function fetchallpositions()
	{
		$query = $this->db->query('SELECT establishedpositionid , establishedpositioncode, establishedpositionname, domicileddepartment  FROM establishedpositions ORDER BY establishedpositionname ASC');
		$result = $query->result();
		if (count($result) > 0) {
			return json_encode($result);
		} else {
			return [];
		}
	}

	#.................................................
	# This saves/update Adevertised Positions to the db 
	#.................................................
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
			$this->db->where('advertiseddepartments', $department);
			$existing = $this->db->get('fer_advertisedpositions')->num_rows();

			if ($existing > 0) {
				// Department exists → delete old entries first
				$this->db->where('advertiseddepartments', $department);
				$this->db->delete('fer_advertisedpositions');
			}

			// Step 2: Insert the new positions
			foreach ($positions as $pos_id) {
				$dataPush = [
					'advertiseddepartments' 		=> $department, // department id
					'advertisedpositions'           => $pos_id      // position id
				];
				$this->db->insert('fer_advertisedpositions', $dataPush);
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

	#.................................................
	# This gets all the Advertised Positions based on the Selected Department
	#.................................................
	public function getDepartmentPositions($departmentId)
	{
		$departmentId = $this->input->post('department');
		$this->db->select('advertisedpositions'); // Only need position IDs to pre-check
		$this->db->from('fer_advertisedpositions');
		$this->db->where('advertiseddepartments', $departmentId);
		$query = $this->db->get();

		$positions = [];
		foreach ($query->result() as $row) {
			$positions[] = $row->advertisedpositions;
		}

		// Return JSON string (conventional)
		$response = [
			'status'    => 1,
			'positions' => $positions
		];
		return json_encode($response);
	}

	#.................................................
	# This loads the Advertised Positions to the datatable
	#.................................................
	public function fetchadvertisedpositions()
	{
		$sqlstr = "
        SELECT 
            ap.advertisedpositionid,
            d.courseofstudyname AS department,
            p.establishedpositionname AS position
        FROM fer_advertisedpositions ap
        LEFT JOIN frs_courseofstudy d ON ap.advertiseddepartments = d.courseofstudycode
        LEFT JOIN establishedpositions p ON ap.advertisedpositions = p.establishedpositioncode
        ORDER BY d.courseofstudyname ASC, p.establishedpositionname ASC
    	";
		$query = $this->db->query($sqlstr);
		$sOutput = '{';
		$sOutput .= '"aaData": [ ';
		if ($query->num_rows() > 0) {
			$sno = 0;
			foreach ($query->result() as $tr) {
				$sno++;
				$position   = trim(ucwords(strtolower($tr->position)));
				$department = trim(ucwords(strtolower($tr->department)));
				$sOutput .= "[";
				$sOutput .= '"' . $sno . '",';
				$sOutput .= '"' . $department . '",';
				$sOutput .= '"' . $position . '",';
				// $sOutput .= '"' . $status . '",';
				// $sOutput .= '"' . $button . '",';
				$sOutput = substr_replace($sOutput, "", -1);
				$sOutput .= "],";
			}
		}
		$sOutput = substr_replace($sOutput, "", -1);
		$sOutput .= '] }';
		return $sOutput;
	}


	// POSITIONS REQUIREMENT FUNCTION
	#.................................................
	// This fetches all departments from the db to Advertised Position module
	#.................................................

	public function fetchPositionsByDepartment($departmentCode)
	{
		$this->db->select('ap.advertisedpositions, p.establishedpositionname AS position');
		$this->db->from('fer_advertisedpositions ap');
		$this->db->join('establishedpositions p', 'ap.advertisedpositions = p.establishedpositioncode', 'left');
		$this->db->where('ap.advertiseddepartments', $departmentCode);
		$this->db->order_by('p.establishedpositionname', 'ASC');
		$query = $this->db->get();
		$positions = [];
		foreach ($query->result() as $row) {
			$positions[] = [
				'code' => $row->advertisedpositions, // this will be used for <option value>
				'description' => $row->position    // this will be visible text
			];
		}
		$response = [
			'status' => 1,
			'positions' => $positions
		];
		return json_encode($response);
	}

	public function getPositionsCodeDomiciledDept($positionCode)
	{
		$this->db->select('p.establishedpositioncode, p.domicileddepartment, d.courseofstudyname');
		$this->db->from('establishedpositions p');
		$this->db->join('frs_courseofstudy d', 'p.domicileddepartment = d.courseofstudycode', 'left');
		$this->db->where('p.establishedpositioncode', $positionCode);
		$query = $this->db->get();

		if ($query->num_rows() > 0) {
			$position = $query->row(); // single row object
			$response = [
				'status' => 1,
				'establishedpositioncode' => $position->establishedpositioncode,
				'domicileddepartment' => $position->courseofstudyname
			];
		} else {
			$response = [
				'status' => 0,
				'message' => 'Position not found'
			];
		}

		return json_encode($response); // returns JSON string like fetchPositionsByDepartment
	}
	##................................................
	// This fetches professional certificate from the db
	#.................................................
	public function fetchprofessionalcert()
	{
		$query = $this->db->query("SELECT certificationid,certificationcode,certificationname FROM fer_certification ORDER BY certificationcode ASC");
		if ($query->num_rows() > 0) {
			foreach ($query->result() as $row) {
				$mdata[] = $row;
			}
			return json_encode($mdata);
		} else {
			return 0;
		}
	}

	##................................................
	// This fetches additional requirements from the db
	#.................................................
	public function fetchadditionalrequirement()
	{
		$query = $this->db->order_by('additionalrequirementid', 'ASC')->get('fer_additionalrequirements');
		if ($query->num_rows() > 0) {
			return $query->result();  // return as an object array
		} else {
			return [];
		}
	}

	##................................................
	// This fetches jssce grades from the db
	#.................................................
	public function fetchjsscegrade()
	{
		$query = $this->db->query("SELECT jsscegradeid , gradecode,  gradedescription, gradevalue FROM  fer_jsscegrades ORDER BY gradecode ASC");
		if ($query->num_rows() > 0) {
			foreach ($query->result() as $row) {
				$mdata[] = $row;
			}
			return json_encode($mdata);
		} else {
			return 0;
		}
	}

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

	public function addpositionreqsetup()
	{
		extract($_POST);
		$row = $this->db
			->select('establishedpositionname')
			->from('establishedpositions')
			->where('establishedpositioncode', $positioncode)
			->get()
			->row();

		$positionName = '';
		if ($row && isset($row->establishedpositionname)) {
			$positionName = $row->establishedpositionname;
		}

		// PREVENT DUPLICATE SUBMISSION
		$this->db->where('positioncode', $positioncode);
		$exists = $this->db->count_all_results('fer_positionsrequirements');

		if ($exists > 0) {
			return json_encode([
				'token'   => $this->token,
				'status'  => 0,
				'message' => 'This position has already been added. Duplicate submission is not allowed.'
			]);
		}

		$checked_requirements =  $jssce_checked . '~' . $ssce_checked . '~' . $ter_checked . '~' . $prof_checked . '~' . $addqua_checked;

		$dataPush = [
			'department'		 		 =>	$department,
			'position'			 		 =>	$positionName,
			'positioncode'		 	 	 =>	$positioncode,
			'category'			     	 =>	$positioncategory,
			'domicileddepartment'		 =>	$domicileddepartment,
			'yearsofexperience'		 	 =>	$yearsofexperience,
			'salarygrade'		     	 =>	$salarygrade,
			'gradelevel'		 		 =>	$gradelevel,
			'SalaryRange1'		 	     =>	$lowrange,
			'SalaryRange2'		 	     =>	$highrange,
			'checked_requirements'		 =>	$checked_requirements
			// 'checked_requirements_lookup'		 =>	$checked_requirements
		];

		$_SESSION['positioncode'] = $positioncode;
		$_SESSION['checked_requirements_tag'] = $checked_requirements;


		$this->db->trans_begin(); //Activate transaction 	
		try {

			$this->db->insert('fer_positionsrequirements', $dataPush);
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

	public function pushjssce()
	{
		$positioncode = $_SESSION['positioncode'];
		$data = [
			'noofsubjects' => $this->input->post('noofsubjects'),
			'sub1'         => $this->input->post('sub1'),
			'sub2'         => $this->input->post('sub2'),
			'mplevel1'     => $this->input->post('mplevel1'),
			'mplevel2'     => $this->input->post('mplevel2')
		];
		// Check if record exists
		$exists = $this->db->where('positioncode', $positioncode)
			->count_all_results('fer_jssce');
		$this->db->trans_start(); // start transaction
		if ($exists) {
			// Update
			$this->db->where('positioncode', $positioncode)
				->update('fer_jssce', $data);
			$message = "Great! SSCE Successfully Updated";
		} else {
			// Insert
			$data['positioncode'] = $positioncode;
			$this->db->insert('fer_jssce', $data);
			$message = "Great! SSCE Successfully Added";
		}
		$this->db->trans_complete(); // end transaction
		if ($this->db->trans_status() === FALSE) {
			$response = [
				'status'  => 0,
				'token'   => $this->token,
				'message' => 'Transaction Failed'
			];
			return json_encode($response);
		}
		$checked_requirements = $_SESSION['checked_requirements_tag'];
		$checked_requirements = explode("~", $checked_requirements);
		$stringtoremove = 'jssce';
		// Check if the string exists
		if (in_array($stringtoremove, $checked_requirements)) {
			// Remove it
			$checked_requirements = array_values(array_diff($checked_requirements, [$stringtoremove]));
		} else {
			//do nothing
		}
		$_SESSION['checked_requirements_tag'] = implode("~", $checked_requirements);
		$response = [
			'status'  => 1,
			'token'   => $this->token,
			'message' => $message,
			'checked_requirements' => $_SESSION['checked_requirements_tag']
		];
		return json_encode($response);
	}

	public function pushssce()
	{
		$positioncode = $_SESSION['positioncode'];
		$data = [
			'nositting'    => $this->input->post('noofsitting'),
			'noofsubjects' => $this->input->post('noofsubject'),
			'sub1'         => $this->input->post('olevelsub1'),
			'sub2'         => $this->input->post('olevelsub2'),
			'mplevel1'     => $this->input->post('plevel1'),
			'mplevel2'     => $this->input->post('plevel2')
		];
		// Check if record exists
		$exists = $this->db->where('positioncode', $positioncode)
			->count_all_results('fer_ssce');
		$this->db->trans_start(); // start transaction
		if ($exists) {
			// Update
			$this->db->where('positioncode', $positioncode)
				->update('fer_ssce', $data);
			$message = "Great! SSCE Successfully Updated";
		} else {
			// Insert
			$data['positioncode'] = $positioncode;
			$this->db->insert('fer_ssce', $data);
			$message = "Great! SSCE Successfully Added";
		}
		$this->db->trans_complete(); // end transaction
		if ($this->db->trans_status() === FALSE) {
			$response = [
				'status'  => 0,
				'token'   => $this->token,
				'message' => 'Transaction Failed'
			];
			return json_encode($response);
		}
		$checked_requirements = $_SESSION['checked_requirements_tag'];
		$checked_requirements = explode("~", $checked_requirements);
		$stringtoremove = 'ssce';
		if (in_array($stringtoremove, $checked_requirements)) {
			// Remove it
			$checked_requirements = array_values(array_diff($checked_requirements, [$stringtoremove]));
		} else {
			//do nothing
		}
		$_SESSION['checked_requirements_tag'] = implode("~", $checked_requirements);
		$response = [
			'status'  => 1,
			'token'   => $this->token,
			'message' => $message,
			'checked_requirements' => $_SESSION['checked_requirements_tag']
		];
		return json_encode($response);
	}

	public function pushtertiary()
	{
		$positioncode = $_SESSION['positioncode'];
		$data = [
			'tertiary1'    			=> $this->input->post('tertiary1'),
			'tertiaryplevel1'     	=> $this->input->post('tertiaryplevel1'),
			'tertiary2' 			=> $this->input->post('tertiary2'),
			'tertiaryplevel2'     	=> $this->input->post('tertiaryplevel2')
		];
		// Check if record exists
		$exists = $this->db->where('positioncode', $positioncode)
			->count_all_results('fer_tertiary');
		$this->db->trans_start(); // start transaction
		if ($exists) {
			// Update
			$this->db->where('positioncode', $positioncode)
				->update('fer_tertiary', $data);
			$message = "Great! Tertiary Successfully Updated";
		} else {
			// Insert
			$data['positioncode'] = $positioncode;
			$this->db->insert('fer_tertiary', $data);
			$message = "Great! Tertiary Successfully Added";
		}
		$this->db->trans_complete();
		if ($this->db->trans_status() === FALSE) {
			$response = [
				'status'  => 0,
				'token'   => $this->token,
				'message' => 'Transaction Failed'
			];
			return json_encode($response);
		}
		$checked_requirements = $_SESSION['checked_requirements_tag'];
		$checked_requirements = explode("~", $checked_requirements);
		$stringtoremove = 'ter';
		if (in_array($stringtoremove, $checked_requirements)) {
			$checked_requirements = array_values(array_diff($checked_requirements, [$stringtoremove]));
		} else {
		}

		$_SESSION['checked_requirements_tag'] = implode("~", $checked_requirements);
		$response = [
			'status'  => 1,
			'token'   => $this->token,
			'message' => $message,
			'checked_requirements' => $_SESSION['checked_requirements_tag']
		];
		return json_encode($response);
	}

	public function pushcertification()
	{
		$positioncode = $_SESSION['positioncode'];

		$data = [
			'certificationname'    			=> $this->input->post('certification')
		];

		// Check if record exists
		$exists = $this->db->where('positioncode', $positioncode)
			->count_all_results('fer_professionalcertification ');

		$this->db->trans_start(); // start transaction

		if ($exists) {
			// Update
			$this->db->where('positioncode', $positioncode)
				->update('fer_professionalcertification', $data);
			$message = "Great! Certification Successfully Updated";
		} else {
			// Insert
			$data['positioncode'] = $positioncode;
			$this->db->insert('fer_professionalcertification', $data);
			$message = "Great! Certification Successfully Added";
		}

		$this->db->trans_complete(); // end transaction

		// If failed
		if ($this->db->trans_status() === FALSE) {
			$response = [
				'status'  => 0,
				'token'   => $this->token,
				'message' => 'Transaction Failed'
			];
			return json_encode($response);
		}

		$checked_requirements = $_SESSION['checked_requirements_tag'];
		$checked_requirements = explode("~", $checked_requirements);
		$stringtoremove = 'prof';
		// Check if the string exists
		if (in_array($stringtoremove, $checked_requirements)) {
			// Remove it
			$checked_requirements = array_values(array_diff($checked_requirements, [$stringtoremove]));
		} else {
			//do nothing
		}

		$_SESSION['checked_requirements_tag'] = implode("~", $checked_requirements);

		// if($_SESSION['checked_requirements_tag'] == ''){
		// 	$_SESSION['positioncode'] = '';
		// }else{

		// }

		// Success
		$response = [
			'status'  => 1,
			'token'   => $this->token,
			'message' => $message,
			'checked_requirements' => $_SESSION['checked_requirements_tag']
		];
		return json_encode($response);
	}

	public function pushaddrequirement()
	{
		$positioncode = $_SESSION['positioncode'];

		// Fetch all requirement codes dynamically
		$requirements = $this->db->get('fer_additionalrequirements')->result();

		$data = [
			'positioncode' => $positioncode
		];

		// Loop through all requirement rows
		foreach ($requirements as $req) {

			// Column name e.g. addrec1
			$col = $req->additionalrequirementcode;

			// Checked or not?
			if ($this->input->post($col)) {
				$data[$col] = 1;        // checkbox checked
			} else {
				$data[$col] = 0;        // checkbox not checked
			}
		}
		// Check if record exists
		$exists = $this->db
			->where('positioncode', $positioncode)
			->count_all_results('fer_saveadditionalrequirement');
		$this->db->trans_start(); // start transaction
		if ($exists) {
			// Update existing row
			$this->db->where('positioncode', $positioncode)
				->update('fer_saveadditionalrequirement', $data);
			$message = "Great! Additional Requirements Successfully Updated";
		} else {
			// Insert new row
			$this->db->insert('fer_saveadditionalrequirement', $data);
			$message = "Great! Additional Requirements Successfully Added";
		}

		$this->db->trans_complete(); // End transaction

		// Handle failure
		if ($this->db->trans_status() === FALSE) {
			return json_encode([
				'status'  => 0,
				'token'   => $this->token,
				'message' => 'Transaction Failed'
			]);
		}

		$checked_requirements = $_SESSION['checked_requirements_tag'];
		$checked_requirements = explode("~", $checked_requirements);
		$stringtoremove = 'addqua';
		// Check if the string exists
		if (in_array($stringtoremove, $checked_requirements)) {
			// Remove it
			$checked_requirements = array_values(array_diff($checked_requirements, [$stringtoremove]));
		} else {
			//do nothing
		}

		$_SESSION['checked_requirements_tag'] = implode("~", $checked_requirements);

		// if($_SESSION['checked_requirements_tag'] == ''){
		// 	$_SESSION['positioncode'] = '';
		// }else{

		// }

		// Return success
		return json_encode([
			'status'  => 1,
			'token'   => $this->token,
			'message' => $message,
			'checked_requirements' => $_SESSION['checked_requirements_tag']
		]);
	}

	#.................................................
	# This loads the Eligibility Status to the datatable
	#.................................................
	public function fetcheligibilitystatus($departmentCode, $positionCode)
	{
		// SQL to fetch only applicants with backfilled positioncode and departmentcode
		$sqlstr = "
	    SELECT 
	        a.applicationno,
			CONCAT(a.surname, ' ', a.othernames) AS applicant_name,
	        a.departmentcode,
	        a.positioncode,
	        p.domicileddepartment AS department,
	        p.establishedpositionname AS position
	    FROM applicantbiodata a
	    LEFT JOIN establishedpositions p ON a.positioncode = p.establishedpositioncode
	    WHERE a.departmentcode = ? AND a.positioncode = ?
	    ORDER BY a.surname ASC
		";

		$query = $this->db->query($sqlstr, [$departmentCode, $positionCode]);

		$sOutput = '{';
		$sOutput .= '"aaData": [ ';

		if ($query->num_rows() > 0) {
			$sno = 0;
			foreach ($query->result() as $tr) {
				$sno++;
				$applicantno   = trim(ucwords(strtoupper($tr->applicationno)));
				$applicant  = trim(ucwords(strtoupper($tr->applicant_name)));
				$department = trim(ucwords(strtoupper($tr->department)));
				$position   = trim(ucwords(strtoupper($tr->position)));

				$sOutput .= "[";
				$sOutput .= '"' . $sno . '",';
				$sOutput .= '"' . $applicantno . '",';
				$sOutput .= '"' . $applicant . '",';
				$sOutput .= '"' . $department . '",';
				$sOutput .= '"' . $position . '"';
				$sOutput .= "],";
			}
		}

		$sOutput = substr_replace($sOutput, "", -1);
		$sOutput .= '] }';
		return $sOutput;
	}

	// public function fetcheligibilitystatus($departmentCode, $positionCode)
	// {
	// 	// 1. Get position eligibility rules
	// 	$rules = $this->getEligibilityRules($positionCode);
	// 	// Example: ['SSCE'=>1, 'JSSCE'=>0, 'NYSC'=>1, 'First Degree'=>1]

	// 	// 2. Get applicants under selected department & position
	// 	$sqlstr = "
    //     SELECT 
    //         SELECT 
    //         a.applicationno,
    //         CONCAT(a.surname, ' ', a.othernames) AS applicant_name,
    //         a.departmentcode,
    //         a.positioncode,
    //         p.domicileddepartment AS department,
    //         p.establishedpositionname AS position
    //     	FROM applicantbiodata a
    //    		 LEFT JOIN establishedpositions p 
    //         ON a.positioncode = p.establishedpositioncode
    //     	WHERE a.departmentcode = ? AND a.positioncode = ?
    //     	ORDER BY a.surname ASC
    // 	";

	// 	$query = $this->db->query($sqlstr, [$departmentCode, $positionCode]);

	// 	// Prepare output
	// 	$sOutput = '{ "aaData": [ ';

	// 	if ($query->num_rows() > 0) {
	// 		$sno = 0;

	// 		foreach ($query->result() as $tr) {
	// 			$sno++;

	// 			$applicantno = trim($tr->applicationno);
	// 			$applicant = trim(ucwords(strtoupper($tr->applicant_name)));
	// 			$department = trim($tr->department);
	// 			$position   = trim($tr->position);
	// 			// $qualification   = trim($tr->qualification);
	// 			// $classgrade   = trim($tr->classgrade);

	// 			// 3. Compute eligibility score
	// 			$scoreData = $this->computeEligibilityScore($tr, $rules);
	// 			$status = $scoreData['status']; // Eligible / Not Eligible
	// 			$score  = $scoreData['score'];  // numeric

	// 			// 4. Build DataTable row
	// 			$sOutput .= "[";
	// 			$sOutput .= '"' . $sno . '",';
	// 			$sOutput .= '"' . $applicantno . '",';
	// 			$sOutput .= '"' . $applicant . '",';
	// 			$sOutput .= '"' . $department . '",';
	// 			$sOutput .= '"' . $position . '",';
	// 			// $sOutput .= '"' . $qualification . '",';
	// 			// $sOutput .= '"' . $classgrade . '"';
	// 			// $sOutput .= '"' . $status . '",';
	// 			// $sOutput .= '"' . $score . '"';
	// 			$sOutput .= "],";
	// 		}
	// 	}

	// 	// Trim trailing comma
	// 	$sOutput = rtrim($sOutput, ',');
	// 	$sOutput .= '] }';

	// 	return $sOutput;
	// }


	// private function getEligibilityRules($positionCode)
	// {
	// 	$query = $this->db->query("
    //     SELECT requirement, required
    //     FROM position_requirements
    //     WHERE positioncode = ?
    //     ", [$positionCode]);

	// 	$rules = [];

	// 	foreach ($query->result() as $r) {
	// 		$rules[$r->requirement] = (int)$r->required;
	// 	}

	// 	return $rules;
	// }

	// private function computeEligibilityScore($applicant, $rules)
	// {
	// 	$score = 0;
	// 	$total = 0;

	// 	foreach ($rules as $requirement => $isRequired) {

	// 		if ($isRequired == 1) {
	// 			$total++;

	// 			// Check applicant document field matches requirement name
	// 			$field = strtolower(str_replace(' ', '', $requirement)); // e.g "First Degree" → "firstdegree"

	// 			if (!empty($applicant->$field)) {
	// 				$score++;
	// 			}
	// 		}
	// 	}

	// 	return [
	// 		"score" => $score,
	// 		"status" => ($score == $total ? "Eligible" : "Not Eligible")
	// 	];
	// }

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

		# -----------------
		# OBAZI'S SECTION
		# -----------------
		# -------------------------------
		# 				REGIMES
		# -------------------------------
		# Insert or Update Regime
		public function adminaddregime(){

			if ($this->status == 'CLOSED'){
				echo json_encode([
					'token'   => $this->token,
					'status'  => 0,
					'message' => 'Sorry! Regime is closed!'
				]);
				exit;			
			}

			extract($_POST);  // contains id, regimeyear, regimeadvertstart, etc.

			date_default_timezone_set('Africa/Lagos');
			$currentYear = date('Y');

			// Default year to current year if empty
			$year = !empty($regimeyear) ? $regimeyear : $currentYear;



			// ----- UPDATE MODE -----
			if (!empty($regimeid) && $regimeid > 0) {

				$updateData = [
					'regimeyear'    => $year,
					'advertstart'   => $regimeadvertstart,
					'advertend'     => $regimeadvertend,
					'regimestart'   => $regimestart,
					'regimeend'     => $regimeend,
				];

				$this->db->where('regimeid', $regimeid);
				$this->db->update('regime', $updateData);

				echo json_encode([
					'token'     => $this->token,
					'status'    => 1,
					'message'   => 'Regime updated successfully',
					'id'        => $id
				]);
				exit;
			}


			// ----- INSERT MODE -----
			// Count existing regimes for this year
			$this->db->where('regimeyear', $year);
			$this->db->where('regimecode LIKE', "RC-$year-%");
			$count = $this->db->count_all_results('regime');

			$nextNumber = $count + 1;

			if ($nextNumber > 9999) {
				echo json_encode([
					'token'   => $this->token,
					'status'  => 0,
					'message' => "Maximum 9999 regimes allowed for year $year"
				]);
				exit;
			}

			// Generate code RC-YYYY-0001
			$padded = str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
			$regimecode = "RC-$year-$padded";

			$dataPush = [
				'regimecode'    => $regimecode,
				'regimeyear'    => $year,
				'advertstart'   => $regimeadvertstart,
				'advertend'     => $regimeadvertend,
				'regimestart'   => $regimestart,
				'regimeend'     => $regimeend,
			];

			$this->db->insert('regime', $dataPush);
			$insertId = $this->db->insert_id();

			echo json_encode([
				'token'      => $this->token,
				'status'     => 1,
				'message'    => 'Regime saved successfully',
				'regimecode' => $regimecode,
				'id'         => $insertId
			]);
			exit;
		}
		// # Position table
		public function adminregimetable(){
			$sql = "SELECT * FROM regime ORDER BY regimecode ASC";
			$query = $this->db->query($sql);
			$sOutput  = '{';
			$sOutput .= '"aaData": [';

			if ($query->num_rows() > 0) {
				$sno = 0;

				foreach ($query->result() as $row) {
					$sno++;

					$status   = trim($row->status);
					$getref = $row->regimeid . "~" . $row->regimecode . "~" . $row->regimeyear. "~" . $row->advertstart. "~" . $row->advertend. "~" . $row->regimestart. "~" . $row->regimeend;
					if ($status=='OPENED'){
					$button1 = "<button type='button' class='btn blue' value='" . $getref . "' onclick='editregime(this.value)'>Edit</button>";
					$button2 = "<button type='button' class='btn red' id='" . $row->regimecode . "' onclick='closeregime(this.id)'>Close Regime</button>";
					}else{
					$button1 = "<button type='button' class='btn blue' value='" . $getref . "' onclick='editregime(this.value)' disabled>Edit</button>";
					$button2 = "<button type='button' class='btn black' id='" . $row->regimecode . "' onclick='reopenregime(this.id)'>Re-Open Regime</button>";
					}

					// Action buttons

					$buttons = "<center>" . $button1 . " " . $button2 . "</center>";

					// Build JSON row line safely
					$sOutput .= '[';
					$sOutput .= '"' . $sno . '",';
					$sOutput .= '"' .$row->regimecode. '",';
					$sOutput .= '"' .$buttons. '"';
					$sOutput .= '],';
				}

				// Remove the trailing comma after the last row
				$sOutput = rtrim($sOutput, ',');
			}

			$sOutput .= '] }';

			return $sOutput;
		}
		# Close Application Session
		public function closethisregime(){

			$regimecode = $_POST['regimecode'];

			$data = [
				'status' => 'CLOSED'
			];   

			// CI3 Query Builder  
			$this->db->where('regimecode', $regimecode); 
			$this->db->update('regime', $data);

			$response = [
				'token'    => $this->token,
				'response' => 1,
				'message'  => 'Regime Succcessfully Closed'
			];

			return json_encode($response);
		}
		# Reopen Regime 
		public function reopenthisregime(){

			$regimecode = $_POST['regimecode'];

			$data = [
				'status' => 'OPENED'
			];   

			// CI3 Query Builder  
			$this->db->where('regimecode', $regimecode); 
			$this->db->update('regime', $data);

			$response = [
				'token'    => $this->token,
				'response' => 1,
				'message'  => 'Regime Succcessfully Opened'
			];

			return json_encode($response);
		}
		# -------------------------------
		#  ESTABLISHED POSITIONS
		# -------------------------------

		# Loadsubjects
		public function getallsubjects() {
			$query = $this->db->query('SELECT * FROM subjects ORDER BY subjectname ASC');
			$result = $query->result();
			if (count($result) > 0) {
				return json_encode($result);
			} else {
				return [];
			}
		} 
		# Load tertiarygrade   
		public function fetchalltertiarygrade(){
			$query = $this->db->order_by('tertiarygradename','ASC')->get('tertiarygrade');
			if($query->num_rows() > 0){
				foreach($query->result() as $row){
					$mdata[] = $row;
				}
				return json_encode($mdata);
			}else{
				return 0;
			}
		}
		# Load tertiarygradelevels   
		public function fetchalltertiarygradelevels(){
			$getgrade = $_GET['getgrade'];
			$query = $this->db->order_by('tertiarygradelevelname','ASC')->get_where('tertiarygradelevel', array('tertiarygradecode' => $getgrade));
			if($query->num_rows() > 0){
				foreach($query->result() as $row){
					$mdata[] = $row;
				}
				return json_encode($mdata);
			}else{
				return 0;
			}
		}
		// # Established Position table
		public function adminestablishedpositiontable(){
			$sql = "SELECT * FROM establishedpositionsw ORDER BY establishedpositionname ASC";
			$query = $this->db->query($sql);
			$sOutput  = '{';
			$sOutput .= '"aaData": [';

			if ($query->num_rows() > 0) {
				$sno = 0;

				foreach ($query->result() as $row) {
					$sno++;

					// Build reference string for edit button
					$getref = $row->establishedpositionid . "~" . $row->establishedpositioncode . "~" . $row->establishedpositionname. "~" . $row->domicileddepartment;

					// Action buttons
					$button1 = "<button type='button' class='btn blue' value='" . $getref . "' onclick='editdeptpositions(this.value)'>Edit</button>";
					$button2 = "<button type='button' class='btn red' value='" . $row->establishedpositioncode . "' onclick='getinfo(this.value)'>Delete</button>";
					$buttons = "<center>" . $button1 . " " . $button2 . "</center>";

					// Build JSON row line safely
					$sOutput .= '[';
					$sOutput .= '"' . $sno . '",';
					$sOutput .= '"' .$row->establishedpositionname. '",';
					$sOutput .= '"' .$buttons. '"';
					$sOutput .= '],';
				}

				// Remove the trailing comma after the last row
				$sOutput = rtrim($sOutput, ',');
			}

			$sOutput .= '] }';

			return $sOutput;
		}
		# Insert or Update Established Position
		public function adminestablishedpositions(){

			extract($_POST);

			# ----- UPDATE MODE -----
			if (!empty($establishedpositionid) && $establishedpositionid > 0) {

				$updateData = [
					'establishedpositioncode'	=>	strtoupper($establishedpositioncode),
					'establishedpositionname'	=>	strtoupper($establishedpositionname),
					'domicileddepartment'		=>	$department,
				];

				$this->db->where('establishedpositionid', $establishedpositionid);
				$this->db->update('establishedpositions', $updateData);

				echo json_encode([
					'token'     => $this->token,
					'status'    => 1,
					'message'   => 'Established Position updated successfully',
					'id'        => $establishedpositionid
				]);
				exit;
			}

			# ----- INSERT MODE -----

			$dataPush = [
				'establishedpositioncode'	=>	strtoupper($establishedpositioncode),
				'establishedpositionname'	=>	strtoupper($establishedpositionname),
				'domicileddepartment'		=>	$department,
			];

			$this->db->insert('establishedpositions', $dataPush);
			$insertId = $this->db->insert_id();

			echo json_encode([
				'token'      => $this->token,
				'status'     => 1,
				'message'    => 'Established Position saved successfully',
				'id'         => $insertId
			]);
			exit;
		}	

		public function fetchalldepartments2()
		{
			$query = $this->db->order_by('departmentname', 'ASC')->get('departments');
			if ($query->num_rows() > 0) {
				foreach ($query->result() as $row) {
					$mdata[] = $row;
				}
				return json_encode($mdata);
			} else {
				return 0;
			}
		}		
}
