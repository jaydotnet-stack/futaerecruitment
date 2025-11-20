<?php

	error_reporting(0);
	session_start();
	
	require('WriteHTML.php');
	
	$passeddata			=	$_SESSION['pdfquestionquery'] ;
	$examYear			=	trim($_SESSION['examyear']);
	$examSections		=	$_SESSION['totalsection'];	
	$examTitle 			= 	$_SESSION['examtitle'];
	
	class myPDF extends PDF_HTML{
		function header()
		{				
			$this->SetFont('helvetica','b',12);
			$this->Cell(0,2,$_SESSION['schoolname'],0,0,'C');
			$this->Ln(5);
			$this->SetFont('helvetica','b',11);
			$this->Cell(0,5,$_SESSION['schooladdress'],0,0,'C');
			$this->Ln();	
			$this->SetFont('helvetica','bu',11);			
			$this->Cell(0,10,'EXAM QUESTIONS POLL',0,0,'C');
			$this->Ln();
			
			# Watemark Image
			# -------------	
			$imageref = base_url().'asset/images/schoolwatermark.jpg';				
			$this->Image($imageref,35,40,150,220);
			
			# School Logo
			# -----------
			$imageref = base_url().'asset/images/logo.jpg';				
			$this->Image($imageref,20,5,20,20);
		}
	
		function footer(){
			$this->SetY(-15);
			$this->SetFont('Arial','',8);
			$this->Cell(0,8,'Page '.$this->PageNo().'/{nb}',0,0,'C');
			$this->Ln(5);
			$this->SetFont('Arial','b',7);
			$this->Cell(0,8,'Powered By Computer Resource Centre (CRC) FUTA',0,0,'C');
		}		
	}	
	$pdf = new myPDF();
	$pdf->AliasNbPages();
	$pdf->AddPage('P','A4',0);					
	$pdf->Line(11,30,206,30); //Line(col,row,col,row)	
	$pdf->SetFont('times','b',9);
	$pdf->Text(11,35,"EXAM TITLE: ");
	$pdf->SetFont('helvetica','',9);
	$pdf->Text(35,35,$examYear.' '.$examTitle);
	$pdf->Line(11,37,206,37); //Line(col,row,col,row)
	
	$ln = 12;	
	$pdf->Ln($ln);
	$pdf->SetFont('Arial');

	$folderName = "questionimages\\"."questionimages".$_SESSION['tableref'];  	
	$target_dir=realpath(APPPATH .'../');
	$folderpath	=	$target_dir."\\".$folderName;	

	$optTotal = $_SESSION['optiontotal'];
	
	foreach($passeddata as $row)
	{
		$QType = trim($row->questiontype);
		if ($QType=='MC')
		{
			$QTypex = "Multiple Choice";
			$imgname ="imgref".$row->id.".jpg";
		}
		else
		{
			$QTypex = "Fill in the Gap";
			$imgname ="imgref".$row->id."b.jpg";
		}
		$imgref=$folderpath . "\\". $imgname;		

		$pen = "<u><b>Index:</b> " .$row->id. " [<b>Question Type:</b> ".$QTypex."]</u><br>";
		$pdf->WriteHTML($pen);
		
		if(file_exists($imgref)) 
		{
			$pdf->Image($imgref,$pdf->GetX(),$pdf->GetY()+5,40,20);
			$pdf->Ln(45);
		}		
		
		$pen = $row->question."<br>";
		$pdf->WriteHTML($pen);		
		if ($QType=='MC')
		{
			$pdf->WriteHTML("<u><b>Answer Options</b></u><br>");
			for($op=1;$op<=$optTotal;$op++)
			{
				if ($op==1)
				{
					$pen = "<b>(a) </b>".$row->optiona."<br>";
					$pdf->WriteHTML($pen);					
				}
				elseif ($op==2)
				{
					$pen = "<b>(b) </b>".$row->optionb."<br>";
					$pdf->WriteHTML($pen);					
				}				
				elseif ($op==3)
				{
					$pen = "<b>(c) </b>".$row->optionc."<br>";
					$pdf->WriteHTML($pen);					
				}				
				elseif ($op==4)
				{
					$pen = "<b>(d) </b>".$row->optiond."<br>";
					$pdf->WriteHTML($pen);					
				}				
				else
				{
					$pen = "<b>(e) </b>".$row->optione."<br>";
					$pdf->WriteHTML($pen);										
				}
			}
			$pdf->WriteHTML("<u><b>Expected Answer</b></u><br>");
			$pen = "<b>[".$row->answeroption."]</b> : ".$row->answer."<br>";
			$pdf->WriteHTML($pen);		
		}
		else
		{
			$pdf->WriteHTML("<u><b>Expected Answer</b></u><br>");
			$pen = $row->answer."<br>";
			$pdf->WriteHTML($pen);	
			if (trim($row->optionb)!='')
			{
				$pdf->WriteHTML("<u><b>Alternate Answer</b></u><br>");
				$pen = $row->optionb."<br>";
				$pdf->WriteHTML($pen);							
			}
			if (trim($row->optionc)!='')
			{
				$pdf->WriteHTML("<u><b>Keywords</b></u><br>");
				$pen = $row->optionb."<br>";
				$pdf->WriteHTML($pen);							
			}			
			
		}
		$pen = "<hr>";
		$pdf->WriteHTML($pen);		
	}

	$pdf->Output();
	
?>