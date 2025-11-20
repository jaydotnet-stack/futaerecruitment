<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	http://codeigniter.com/user_guide/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There area two reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router what URI segments to use if those provided
| in the URL cannot be matched to a valid route.
|
*/

$route['default_controller'] 		= 	"applicants";

#++++++++++++++++++++++++++++++++++++++++++++++++#
# APPLICANT SECTION                              #
#++++++++++++++++++++++++++++++++++++++++++++++++#

# Applicant's Views/User-Interface Loaders 
# -----------------------------------------
$route['appcrtacct']			= 	"applicants/applicationaccountcreator";
$route['applogin']				= 	"applicants/applicantloginvalidation";
$route['appdb']					= 	"applicants/applicantdashboard";
$route['appfrm']				= 	"applicants/applicantformapplication";

# Add/Update Operations
$route['pushtag1']				= 	"applicants/addupdatepage1";
$route['pushtag2']				= 	"applicants/addupdatepage2";
$route['pushtag3']				= 	"applicants/addupdatepage3";
$route['pushtag4']				= 	"applicants/addupdatepage4";
$route['pushtag4b']				= 	"applicants/addupdatepage4b";
$route['pushtag5']				= 	"applicants/addupdatepage5";
$route['pushtag5b']				= 	"applicants/addupdatepage5b";
$route['pushtag6']				= 	"applicants/addupdatepage6";
$route['pushtag6b']				= 	"applicants/addupdatepage6b";
$route['pushtag7']				= 	"applicants/addupdatepage7";
$route['pushtag7b']				= 	"applicants/addupdatepage7b";
$route['pushtag8']				= 	"applicants/addupdatepage8";
$route['pushtag8b']				= 	"applicants/addupdatepage8b";
$route['pushtag9']				= 	"applicants/addupdatepage9";
$route['pushtag10']				= 	"applicants/addupdatepage10";
$route['pushtag11']				= 	"applicants/addupdatepage11";
$route['pushtag12']				= 	"applicants/addupdatepage12";
$route['pushtag13']				= 	"applicants/addupdatepage13";
$route['pushtag14']				= 	"applicants/addupdatepage14";
$route['pushtag15']				= 	"applicants/addupdatepage15";
$route['pushtag16']				= 	"applicants/addupdatepage16";
$route['pushtag17']				= 	"applicants/addupdatepage17";
$route['pushtag18']				= 	"applicants/addupdatepage18";
$route['pushtag19']				= 	"applicants/addupdatepage19";
$route['pushtag20']				= 	"applicants/addupdatepage20";
$route['pushtag21']				= 	"applicants/addupdatepage21";
$route['pushtag22']				= 	"applicants/addupdatepage22";
$route['pushtag23']				= 	"applicants/addupdatepage23";
$route['appfinal']				= 	"applicants/applicationfinalizer";

# Deletion Operations
$route['instdel']				= 	"applicants/applicantdeleteinstitution";
$route['qualdel']				= 	"applicants/applicantdeletequalification";
$route['profqualdel']			= 	"applicants/applicantdeleteprofessionalqualification";
$route['distinctdel']			= 	"applicants/applicantdeletedistinction";
$route['rvwjournaldel']			= 	"applicants/applicantdeletereviewedjournal";
$route['rvwjournaldel']			= 	"applicants/applicantdeletereviewedjournal";
$route['exexamdel']			    = 	"applicants/applicantdeleteexternalexaminer";
$route['wrkexpdel']				= 	"applicants/applicantdeleteworkexperience";
$route['projsupdel']			= 	"applicants/applicantdeleteprojectsupervision";
$route['rschprogdel']			= 	"applicants/applicantdeleteresearchinprogress";
$route['fellowdel']				= 	"applicants/applicantdeletefellowship";
$route['grtdel']				= 	"applicants/applicantdeletegrant";
$route['thesdel']				= 	"applicants/applicantdeletethesis";
$route['bksdel']				= 	"applicants/applicantdeletebook";
$route['jnldel']				= 	"applicants/applicantdeletejournal";
$route['papdel']				= 	"applicants/applicantdeletepaper";
$route['confprodel']			= 	"applicants/applicantdeleteconferenceproceeding";
$route['monodel']				= 	"applicants/applicantdeletemonograph";
$route['confdel']				= 	"applicants/applicantdeleteconference";
$route['extradel']				= 	"applicants/applicantdeleteextracurricular";
$route['refereedel']			= 	"applicants/applicantdeletereferee";

# Record fetch operations
$route['fetctas']				= 	"applicants/fetchallstates";
$route['fetctalg']				= 	"applicants/fetchalllgas";
$route['fetctpst']				= 	"applicants/fetchallapplyablepositions";
$route['fetctdept']				= 	"applicants/fetchalldepartments";
$route['fetctinstattend']		= 	"applicants/fetchapplicantinstitution";
$route['fetctacadqual']			= 	"applicants/fetchapplicantacademicqualification";
$route['fetctprofqual']			= 	"applicants/fetchapplicantprofessionalqualification";
$route['fetctdisc']				= 	"applicants/fetchapplicantdistinctions";
$route['fetctrevjnl']			= 	"applicants/fetchapplicantreviewedjournals";
$route['fetctexexam']			= 	"applicants/fetchapplicantexternalexaminer";
$route['fetctwrkexp']			= 	"applicants/fetchapplicantworkexperience";
$route['fetctprojsup']			= 	"applicants/fetchapplicantprojectsupervision";
$route['fetctrschprog']			= 	"applicants/fetchapplicantresearchinprogress";
$route['fetctfellow']			= 	"applicants/fetchapplicantfellowship";
$route['fetctgrt']				= 	"applicants/fetchapplicantgrants";
$route['fetctthes']				= 	"applicants/fetchapplicantthesis";
$route['fetctbks']				= 	"applicants/fetchapplicantbooks";
$route['fetctjnl']				= 	"applicants/fetchapplicantjournals";
$route['fetctpaps']				= 	"applicants/fetchapplicantpapers";
$route['fetctconfpro']			= 	"applicants/fetchapplicantconferenceproceedings";
$route['fetctmono']				= 	"applicants/fetchapplicantmonographs";
$route['fetctconf']				= 	"applicants/fetchapplicantconferences";
$route['fetctextra']			= 	"applicants/fetchapplicantextracurricularactivities";
$route['fetctref']				= 	"applicants/fetchapplicantreferees";
$route['fetctappinfo']			= 	"applicants/fetchapplicantcomprehensiveinfo";

# Acknowledgement Slip Loader
$route['getappacknw']			=	"applicants/acknowledgementslip";

# Applicant's Logout Operation
$route['applogout']				= 	"applicants/applicantlogout";

#++++++++++++++++++++++++++++++++++++++++++++++++#
# SITE MANAGER SECTION                           #
#++++++++++++++++++++++++++++++++++++++++++++++++#

# Site Manager's View
# -----------------------------------------------
$route['manager']		= 	"sitemanager/adminlogin";
$route['mlogin']		= 	"sitemanager/managerlogin";
$route['smdb']			= 	"sitemanager/sysdashboard";
$route['loadapps']		= 	"sitemanager/loadallapplicants";
$route['fetchapps']		= 	"sitemanager/fetchallapplicants";
$route['pwdupd']		= 	"sitemanager/updateapplicantpassword";
$route['showappdtl']	= 	"utitlities/applicantformapplication";
$route['manlogout']		= 	"sitemanager/logout";

#DORCAS MODULE
#+++++++++++++++++++++++++++++++++++#
$route['loadlestp']	    	= 	"sitemanager/loadestablishedpositions";
$route['loadnte']		    = 	"sitemanager/loadnonteachingeligibility";
$route['loadpsm']	    	= 	"sitemanager/loadpositionsetup";
$route['loaddept']		    = 	"sitemanager/fetchalldepartments";
$route['loadpstbd']		    = 	"sitemanager/fetchPositionsByDepartment";
$route['loadntd']		    = 	"sitemanager/loadNonTeachingDepartments";
$route['loadpst']		    = 	"sitemanager/fetchallpositions";
$route['loadoleb']		    = 	"sitemanager/fetcholeb";
$route['loadaddreq']		= 	"sitemanager/fetchadditionalrequirement";
$route['loadolg']		    = 	"sitemanager/fetcholevelgrade";
$route['loadtertiary']		= 	"sitemanager/fetchtertiary";
$route['loadpasslevel']		= 	"sitemanager/fetchpasslevel";
$route['loadsubject']		= 	"sitemanager/fetcholevelsubj";
$route['pushnonacadsetup']	= 	"sitemanager/addnonacadeligsetup";
$route['pushpositionsetup']	=   "sitemanager/savepositionsetup";
$route['getdeptpos']	        =   "sitemanager/getDepartmentPositions";
#+++++++++++++++++++++++++++++++++++#

#DORCAS MODULE
#+++++++++++++++++++++++++++++++++++#
$route['loadlestp']	    	        = 	"sitemanager/loadpositionrequirement";
$route['fetchadpost']	            = 	"sitemanager/fetchadvertisedpositions";
$route['loadnte']		            = 	"sitemanager/loadnonteachingeligibility";
$route['loadpsm']	    	        = 	"sitemanager/loadpositionsetup";
$route['loaddept']		            = 	"sitemanager/fetchalldepartments";
$route['loadpstbd']		            = 	"sitemanager/fetchPositionsByDepartment";
$route['loadntd']		            = 	"sitemanager/loadNonTeachingDepartments";
$route['loadpst']		            = 	"sitemanager/fetchallpositions";
$route['loadoleb']		            = 	"sitemanager/fetcholeb";
$route['loadaddreq']		        = 	"sitemanager/fetchadditionalrequirement";
$route['loadolg']		            = 	"sitemanager/fetcholevelgrade";
$route['loadjssceg']		        = 	"sitemanager/fetchjsscegrade";
$route['loadtertiary']		        = 	"sitemanager/fetchtertiary";
$route['loadpasslevel']		        = 	"sitemanager/fetchpasslevel";
$route['loadsubject']		        = 	"sitemanager/fetcholevelsubj";
$route['loadpcert']		            = 	"sitemanager/fetchprofessionalcert";
$route['pushnonacadsetup']	        = 	"sitemanager/addnonacadeligsetup";
$route['pushpositionsetup']	        =   "sitemanager/savepositionsetup";
$route['getdeptpos']	            =   "sitemanager/getDepartmentPositions";
$route['getposcdomd']	            =   "sitemanager/getPositionsCodeDomiciledDept";
$route['getdeptposfpr']	            =   "sitemanager/getDepartmentPositionsforPositionRequirement";
$route['pushpositionreqsetup']	    =   "sitemanager/savepositionreqsetup";
$route['pushjssce']	                =   "sitemanager/pushjssce";
$route['pushssce']	                =   "sitemanager/pushssce";
$route['pushtertiary']	            =   "sitemanager/pushtertiary";
$route['pushcertification']	        =   "sitemanager/pushcertification";
$route['pushaddrequirement']	    =   "sitemanager/pushaddrequirement";
$route['fetcheligibilitystatus']	=   "sitemanager/fetcheligibilitystatus";

$route['fetchNonTeachingDepartments']	=   "sitemanager/fetchNonTeachingDepartments";
$route['fetchAcademicDepartments']	=   "sitemanager/fetchAcademicDepartments";
#+++++++++++++++++++++++++++++++++++#


#JAYTECH MODULE
#+++++++++++++++++++++++++++++++++++#
$route['loadfinalizedapps']		        = 	"sitemanager/loadfinalizedapplicants";
$route['fetchfinalizedappbycat']		= 	"sitemanager/fetchfinalizedapplicantsbycategory";
$route['exp2word']		                = 	"sitemanager/exporttoword";
$route['exp2excel']		                = 	"sitemanager/exporttoexcel";
$route['exp2pdf']		                = 	"sitemanager/exporttopdf";
$route['showapporalresult']	            = 	"utitlities/applicantformapplicationoralresult";

//OBAZI'S SECTION

//REGIME SETUP SECTION
$route['regimeview']		    = 	"sitemanager/regimeview";
$route['addregime']	            = 	"sitemanager/adminaddregime";
$route['fetchregimes']	        = 	"sitemanager/adminregimetable";
$route['closeregime']	        = 	"sitemanager/closethisregime";
$route['reopenregime']	        = 	"sitemanager/reopenthisregime";

//ESTABLISHED POSITION SETUP SECTION
$route['establishedpositionsview']    = 	"sitemanager/establishedpositionsview";
$route['getsubjects']                 = 	"sitemanager/getallsubjects";
$route['fetctgrade']				  = 	"sitemanager/fetchalltertiarygrade";
$route['fetctgradelevel']			  = 	"sitemanager/fetchalltertiarygradelevels";



$route['addestablishedpositions']	  = 	"sitemanager/adminestablishedpositions";
$route['fetchestablishedpositions']	  = 	"sitemanager/adminestablishedpositiontable";





#Eligibility Setup View
$route['loadeligfrm']		    = 	"sitemanager/loadacadeligiblityview";
$route['fetchallelgreq']		= 	"sitemanager/fetchallelgreq";


//POSTION SETUP SECTION
$route['positionsetupview']		= 	"sitemanager/eligiblepositionsetupview";
$route['allcategories']	        = 	"sitemanager/fetchallcategories";
$route['alldepartments2']	    = 	"sitemanager/fetchalldepartments2";
$route['allpositons']		    = 	"sitemanager/fetchallpositions";







$route['positionsetup']	        = 	"sitemanager/positionsetup";


$route['advpositionstable']		= 	"sitemanager/fetctadvertisedpositionintotable";
// $route['fetcteligiblepositons'] = 	"sitemanager/fetctalleligiblepositons";

$route['adminaddeligiblity']	= 	"sitemanager/adminaddeligiblity";
$route['eligiblepositionsetup']	= 	"sitemanager/eligiblepositionsetup";
$route['advertiseddpts']		= 	"sitemanager/fetctalladvertiseddpts";
$route['advertposition']        = 	"sitemanager/fetctalladvtisedpositons";


# -----------------------
# Banji Applicant's Views/User-Interface Loaders 
#------------------------
$route['appcv']				    = 	"applicants/applicantcurriclumvitae";
$route['pushtag9b']				= 	"applicants/addupdatepage9b";
# Deletion Operations
$route['olevedel']				= 	"applicants/applicantdeleteolevel";
$route['oleldel']				= 	"applicants/applicantdeleteolevel";

$route['fetctsubj']				= 	"applicants/fetchallsubjects";
$route['fetctgrad']				= 	"applicants/fetchallgrades";
$route['fetctoleve']			= 	"applicants/fetcholevel";




$route['404_override'] 	= 	'';
#+++++++++++++++++++++++++++++++++++#
/* End of file routes.php */
/* Location: ./application/config/routes.php */