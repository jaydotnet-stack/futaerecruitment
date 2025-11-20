<?php
	error_reporting(0);
	session_start();
	
	$passeddata	=	$_SESSION['pdfarray'];
	$strhead	=	trim($passeddata['faculty']). ", DEPARTMENT OF ".trim($passeddata['department']);
	$titlehead	=	$_SESSION['examtitle'];	
	
	require('fpdf.php');
				
	$pdf = new FPDF();	
	$pdf->AddPage();
	$pdf->SetFont('helvetica','b',12);
	$pdf->Text(60,10,$_SESSION['schoolname']);
	$pdf->SetFont('helvetica','b',11);
	$pdf->Text(60,16,$_SESSION['schooladdress']);
	$pdf->SetFont('helvetica','bu',12);
	$pdf->Text(74,27,"COMPUTER BASED EXAM RESULT",'L');
	$pdf->SetFont('helvetica','',11);
	//$pdf->Text(67,35,$titlehead,'L');	
	
	# Watemark Image
	# -------------	
	$imageref = base_url().'asset/images/schoolwatermark.jpg';			
	//$pdf->Image($imageref,35,40,150,220);
	
	# School Logo
	# -----------
	$imagerefx = base_url().'asset/images/logo.jpg';			
	$pdf->Image($imagerefx,20,5,20,20);

	# Report Title
	# ------------ 
	$pdf->SetFont('helvetica','b',12);
	$pdf->Line(20,52,206,52); //Line(col,row,col,row)
	$pdf->SetFont('times','b',9);
	$pdf->Text(20,40,"EXAM TITLE: ".$titlehead);	
	#$pdf->Text(20,45,"FACULTY: ".$passeddata['faculty']);
	#$pdf->Text(20,50,"DEPARTMENT: ".$passeddata['department']);
	$pdf->Ln(44);
	$pdf->SetX(20);
	$pdf->SetFillColor(193,229,252); // Background color of header 
	$pdf->SetFont('helvetica','b',8);
	$pdf->Cell(10,8,'#',1,0,'C',true);
	$pdf->Cell(30,8,'Exam No',1,0,'L',true);
	$pdf->Cell(134,8,'Candidate Name',1,0,'L',true);
	$pdf->Cell(12,8,'Score',1,0,'C',true);

	$pdf->SetFont('helvetica','',7);
	$Line =101;

	$candidates = $passeddata['candidates'];	
	$coursetotal 	=	count($candidates);

	# Iterating through candidates records
	# ------------------------------------
	$sn=0;
	foreach($candidates as $row)
	{	
		$sn++;
		$pdf->Ln();
		$pdf->SetX(20);
		$pdf->SetFont('helvetica','',7);
		$pdf->Cell(10,8,$sn,1,0,'C',false);
		$pdf->Cell(30,8,$row->referenceno,1,0,'L',false);		
		$pdf->Cell(134,8,$row->fullname,1,0,'L',false);
		$pdf->SetFont('helvetica','',8);
		$pdf->Cell(12,8,$row->finalscore,1,0,'C',false);	
		$Line +=10;		
	}

	$Line +=25;
	# Attestation
	# -----------
	$pdf->SetFont('helvetica','b',12);
	$pdf->Line(20,$Line,200,$Line); //Line(col,row,col,row)
	$pdf->SetFont('times','b',9);
	
	$pdf->Text(20,$Line-1,"CERTIFICATION");
	$Line+=5;
	$pdf->SetFont('times','',10);		
	$pdf->Text(20,$Line,"I ".$FullName." certify that the above information is complete and accurate");
	
	$Line+=15;
	# Signatures
	# ----------	
	# Student:
	$pdf->SetFont('helvetica','b',12);
	$pdf->Line(20,$Line,80,$Line); //Line(col,row,col,row)
	$pdf->SetFont('times','b',9);
	$pdf->Text(30,$Line+3,"ICT Director Sign. & Date");
	# Registration Officer
	$pdf->SetFont('helvetica','b',12);
	$pdf->Line(120,$Line,180,$Line); //Line(col,row,col,row)
	$pdf->SetFont('times','b',9);
	$pdf->Text(140,$Line+3,"HOD Sign. & Date");
	
	$pdf->Output();
	
?>