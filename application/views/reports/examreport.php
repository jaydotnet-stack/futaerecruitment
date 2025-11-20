<?php

	error_reporting(0);
	session_start();
	
	require('WriteHTML.php');
	
	$passeddata			=	$_SESSION['pdfexamquery'];
	$fullname 			=	$passeddata['fullname'];
	$examno				=	$passeddata['examno'];
	$totalquestion		=	$passeddata['totalquestion'];
	$totalpassed		=	$passeddata['totalpassed'];
	$totalfailed		=	$passeddata['totalfailed'];
	$markweight			=	$passeddata['markweight'];
	$finalscore			=	$passeddata['finalscore'];
	$questionIndexArr 	=	explode(",",$passeddata['questionlist']);
	$questionTypeArr 	=	explode(",",$passeddata['questiontype']);
	$questionWordsArr	=	explode("~",$passeddata['questionsword']);
	$expectedAnsArr		=	explode("~",$passeddata['expectedanswer2']);
	$specifiedAnsArr	=	explode("~",$passeddata['specifiedans2']);
	$specifiedAnsArrx	=	explode("~",$passeddata['specifiedans1']);
	$remarksArr			=	explode(",",$passeddata['markremarks']);	
	$examYear			=	trim($_SESSION['examyear']);
	$examSections		=	$_SESSION['totalsection'];	
	$examTitle 			= 	$_SESSION['examtitle'];
	$arrTotal			=	count($questionWordsArr);
	
	class myPDF extends PDF_HTML{
		function header()
		{				
			$this->SetFont('helvetica','b',12);
			$this->Cell(0,2,'FEDERAL UNIVERSITY OF TECHNOLOGY, AKURE',0,0,'C');
			$this->Ln(5);
			$this->SetFont('helvetica','b',11);
			$this->Cell(0,5,'P.M.B 704, AKURE, ONDO STATE, NIGERIA.',0,0,'C');
			$this->Ln();	
			$this->SetFont('helvetica','bu',11);			
			$this->Cell(0,10,'EXAM QUERY',0,0,'C');
			$this->Ln();
			
			# Watemark Image
			# -------------	
			$imageref = base_url().'asset/images/schoolwatermark.jpg';				
			$this->Image($imageref,35,40,150,220);
			
			# School Logo
			# -----------
			$imageref = base_url().'asset/images/schoolLogo.png';				
			$this->Image($imageref,20,5,20,20);
		}
	
		function footer(){
			$this->SetY(-15);
			$this->SetFont('Arial','',8);
			$this->Cell(0,8,'Page '.$this->PageNo().'/{nb}',0,0,'C');
			$this->Ln(5);
			$this->SetFont('Arial','b',7);
			$this->Cell(0,8,$_SESSION['schoolname'],0,0,'C');
		}		
	}	
	$pdf = new myPDF();
	$pdf->AliasNbPages();
	$pdf->AddPage('P','A4',0);							
	
	$pdf->SetFont('times','b',9);
	$pdf->Text(11,35,"EXAM TITLE: ");
	$pdf->SetFont('helvetica','',9);
	$pdf->Text(45,35,$examYear.' '.$examTitle);

	$pdf->SetFont('times','b',9);
	$pdf->Text(11,40,"CANDIDATE NAME: ");
	$pdf->SetFont('helvetica','',9);
	$pdf->Text(45,40,$fullname);
	
	$pdf->SetFont('times','b',9);
	$pdf->Text(11,45,"ExAM. NUMBER: ");
	$pdf->SetFont('helvetica','',9);
	$pdf->Text(45,45,$examno);
		
	$pdf->Line(11,47,206,47); //Line(col,row,col,row)
	$ln = 20;	
	$pdf->Ln($ln);
	$pdf->SetFont('Arial');
	$c=0;
	for($r=0;$r<$arrTotal;$r++)
	{
		$c++;
		$QType = $questionTypeArr[$r];
		if ($QType=='MC')
		{
			$QTypex = "Multiple Choice";
		}
		else
		{
			$QTypex = "Fill in the Gap";
		}
	

		$folderName = "questionimages\\"."questionimages".$_SESSION['tableref'];  	
		$target_dir=realpath(APPPATH .'../');
		$folderpath	=	$target_dir."\\".$folderName;		                
		if ($QType=='MC')
		{
			$imgname ="imgref".$questionIndexArr[$r].".jpg";
		}
		else
		{
			$imgname ="imgref".$questionIndexArr[$r]."b.jpg";
		}		
		//$imgname ="imgref5.jpg";
		
		$imgref=$folderpath . "\\". $imgname;		
				
		
		$pen = "<u><b>SN:</b> " .$c. "    [<b>Question Index:</b> " .$questionIndexArr[$r]. "] [<b>Question Type:</b> ".$QTypex."]</u><br>";
		$pdf->WriteHTML($pen);
		
		//$pen = $imgref;
		//$pdf->WriteHTML($pen);
	
		if(file_exists($imgref)) 
		{
			$pdf->Image($imgref,$pdf->GetX(),$pdf->GetY()+5,40,20);
			$pdf->Ln(45);
		}
		

		$pen = $questionWordsArr[$r]."<br>";
		$pdf->WriteHTML($pen);
		$pdf->WriteHTML("<u>Expected Answer</u><br>");
		$pen = $expectedAnsArr[$r]."<br>";
		$pdf->WriteHTML($pen);
		$pdf->WriteHTML("<u>Answer Supplied</u><br>");

		if ($QType=='MC')
		{
			$pen = "[<b>".$specifiedAnsArrx[$r]."</b>] : ".$specifiedAnsArr[$r]."<br>";
			$pdf->WriteHTML($pen);						
		}
		else
		{
			$pen = $specifiedAnsArr[$r]."<br>";
			$pdf->WriteHTML($pen);			
		}

		$pdf->WriteHTML("<u><b>Remarks</b></u><br>");
		$pen = $remarksArr[$r]."<br><hr>";
		$pdf->WriteHTML($pen);
		
	}	
	$pdf->AddPage('P','A4',0);	
	$ln=7;
	$pdf->Ln($ln);	
	$pdf->WriteHTML("<b>SUMMARY<b><br>");	
	$pdf->Line(11,42,206,42); //Line(col,row,col,row)
	$ln = 5;	
	$pdf->Ln($ln);
	$pdf->SetFont('times','b',9);
	$pdf->Text(11,50,"Total Questions Taken  = ");
	$pdf->SetFont('helvetica','',9);
	$pdf->Text(50,50,$totalquestion);
	$pdf->SetFont('times','b',9);
	$pdf->Text(11,57,"Total Questions Passed  = ");
	$pdf->SetFont('helvetica','',9);
	$pdf->Text(50,57,$totalpassed);
	$pdf->SetFont('times','b',9);
	$pdf->Text(11,64,"Total Questions Failed  = ");
	$pdf->SetFont('helvetica','',9);
	$pdf->Text(50,64,$totalfailed);
	$pdf->SetFont('times','b',9);
	$pdf->Text(11,71,"Weight Per Mark           = ");
	$pdf->SetFont('helvetica','',9);
	$pdf->Text(50,71,$markweight);
	$pdf->SetFont('times','b',9);
	$pdf->Text(11,78,"Final Score Earned       = ");
	$pdf->SetFont('helvetica','',9);
	$pdf->Text(50,78,$finalscore);
	
	$pdf->SetFont('helvetica','',9);
	$pdf->Text(14,100,'CBT Manager/Director/Coordinator');
	$pdf->Text(100,100,'Head of Department');
	$pdf->Text(24,103,'Signature & Date');
	$pdf->Text(102,103,'Signature & Date');
	$pdf->Line(11,97,70,97); //Line(col,row,col,row)
	$pdf->Line(80,97,145,97); //Line(col,row,col,row)
	$pdf->Output();
	
?>