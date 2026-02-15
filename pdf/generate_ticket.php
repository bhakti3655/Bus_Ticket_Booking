<?php
session_start();
require_once '../config/database.php';
require_once 'tcpdf/tcpdf.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$database = new Database();
$conn = $database->getConnection();

// Get booking details
if (!isset($_GET['booking_id'])) {
    header("Location: ../dashboard.php");
    exit();
}

$booking_id = $_GET['booking_id'];
$booking_query = "SELECT b.*, bus.bus_name, bus.bus_number, bus.from_location, bus.to_location, bus.departure_date, bus.departure_time, bus.arrival_time 
                  FROM bookings b 
                  JOIN buses bus ON b.bus_id = bus.id 
                  WHERE b.id = ? AND b.user_id = ? AND b.payment_status = 'completed'";
$booking_stmt = $conn->prepare($booking_query);
$booking_stmt->execute([$booking_id, $_SESSION['user_id']]);
$booking = $booking_stmt->fetch(PDO::FETCH_ASSOC);

if (!$booking) {
    header("Location: ../dashboard.php");
    exit();
}

// Create new PDF document
class MYPDF extends TCPDF {
    public function Header() {
        // Logo
        $this->SetFont('helvetica', 'B', 20);
        $this->Cell(0, 15, 'BusTicket', 0, false, 'C', 0, '', 0, false, 'M', 'M');
        $this->Ln();
        $this->SetFont('helvetica', '', 10);
        $this->Cell(0, 10, 'Online Bus Ticket Booking System', 0, false, 'C', 0, '', 0, false, 'M', 'M');
        $this->Ln(20);
    }
    
    public function Footer() {
        $this->SetY(-15);
        $this->SetFont('helvetica', 'I', 8);
        $this->Cell(0, 10, 'Page '.$this->getAliasNumPage().'/'.$this->getAliasNbPages(), 0, false, 'C', 0, '', 0, false, 'T', 'M');
    }
}

// Create new PDF document
$pdf = new MYPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

// Set document information
$pdf->SetCreator('BusTicket');
$pdf->SetAuthor('BusTicket System');
$pdf->SetTitle('Bus Ticket - ' . $booking['booking_number']);

// Set default header data
$pdf->SetHeaderData(PDF_HEADER_LOGO, PDF_HEADER_LOGO_WIDTH, PDF_HEADER_TITLE, PDF_HEADER_STRING);

// Set header and footer fonts
$pdf->setHeaderFont(Array(PDF_FONT_NAME_MAIN, '', PDF_FONT_SIZE_MAIN));
$pdf->setFooterFont(Array(PDF_FONT_NAME_DATA, '', PDF_FONT_SIZE_DATA));

// Set default monospaced font
$pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);

// Set margins
$pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
$pdf->SetHeaderMargin(PDF_MARGIN_HEADER);
$pdf->SetFooterMargin(PDF_MARGIN_FOOTER);

// Set auto page breaks
$pdf->SetAutoPageBreak(TRUE, PDF_MARGIN_BOTTOM);

// Set image scale factor
$pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

// Add a page
$pdf->AddPage();

// Set font
$pdf->SetFont('helvetica', '', 12);

// Ticket Header
$pdf->SetFont('helvetica', 'B', 16);
$pdf->Cell(0, 10, 'BUS TICKET', 0, 1, 'C');
$pdf->Ln(5);

// Booking Information
$pdf->SetFont('helvetica', 'B', 12);
$pdf->Cell(0, 10, 'Booking Information', 0, 1, 'L');
$pdf->SetFont('helvetica', '', 10);

$pdf->Cell(40, 8, 'Booking Number:', 0, 0);
$pdf->Cell(0, 8, $booking['booking_number'], 0, 1);

$pdf->Cell(40, 8, 'Transaction ID:', 0, 0);
$pdf->Cell(0, 8, $booking['transaction_id'], 0, 1);

$pdf->Cell(40, 8, 'Booking Date:', 0, 0);
$pdf->Cell(0, 8, date('d M Y', strtotime($booking['booking_date'])), 0, 1);

$pdf->Ln(5);

// Passenger Information
$pdf->SetFont('helvetica', 'B', 12);
$pdf->Cell(0, 10, 'Passenger Information', 0, 1, 'L');
$pdf->SetFont('helvetica', '', 10);

$pdf->Cell(40, 8, 'Name:', 0, 0);
$pdf->Cell(0, 8, $booking['passenger_name'], 0, 1);

$pdf->Cell(40, 8, 'Mobile:', 0, 0);
$pdf->Cell(0, 8, $booking['passenger_mobile'], 0, 1);

$pdf->Cell(40, 8, 'Email:', 0, 0);
$pdf->Cell(0, 8, $booking['passenger_email'], 0, 1);

$pdf->Cell(40, 8, 'Passengers:', 0, 0);
$pdf->Cell(0, 8, $booking['total_passengers'], 0, 1);

$pdf->Ln(5);

// Journey Information
$pdf->SetFont('helvetica', 'B', 12);
$pdf->Cell(0, 10, 'Journey Information', 0, 1, 'L');
$pdf->SetFont('helvetica', '', 10);

$pdf->Cell(40, 8, 'Bus Name:', 0, 0);
$pdf->Cell(0, 8, $booking['bus_name'], 0, 1);

$pdf->Cell(40, 8, 'Bus Number:', 0, 0);
$pdf->Cell(0, 8, $booking['bus_number'], 0, 1);

$pdf->Cell(40, 8, 'From:', 0, 0);
$pdf->Cell(0, 8, $booking['from_location'], 0, 1);

$pdf->Cell(40, 8, 'To:', 0, 0);
$pdf->Cell(0, 8, $booking['to_location'], 0, 1);

$pdf->Cell(40, 8, 'Date:', 0, 0);
$pdf->Cell(0, 8, date('d M Y', strtotime($booking['departure_date'])), 0, 1);

$pdf->Cell(40, 8, 'Departure:', 0, 0);
$pdf->Cell(0, 8, date('h:i A', strtotime($booking['departure_time'])), 0, 1);

$pdf->Cell(40, 8, 'Arrival:', 0, 0);
$pdf->Cell(0, 8, date('h:i A', strtotime($booking['arrival_time'])), 0, 1);

$pdf->Ln(5);

// Payment Information
$pdf->SetFont('helvetica', 'B', 12);
$pdf->Cell(0, 10, 'Payment Information', 0, 1, 'L');
$pdf->SetFont('helvetica', '', 10);

$pdf->Cell(40, 8, 'Payment Method:', 0, 0);
$pdf->Cell(0, 8, $booking['payment_method'], 0, 1);

$pdf->Cell(40, 8, 'Payment Status:', 0, 0);
$pdf->Cell(0, 8, 'Completed', 0, 1);

$pdf->Cell(40, 8, 'Total Amount:', 0, 0);
$pdf->SetFont('helvetica', 'B', 10);
$pdf->Cell(0, 8, '₹' . number_format($booking['total_amount']), 0, 1);

$pdf->Ln(10);

// Important Information
$pdf->SetFont('helvetica', 'B', 12);
$pdf->Cell(0, 10, 'Important Information', 0, 1, 'L');
$pdf->SetFont('helvetica', '', 10);

$important_info = array(
    'Please arrive at the bus station 30 minutes before departure time',
    'Carry a valid ID proof along with this ticket',
    'Show the booking number to the bus conductor',
    'Keep this ticket safe for your journey',
    'For any queries, contact our customer support'
);

foreach ($important_info as $info) {
    $pdf->Cell(10, 8, '•', 0, 0);
    $pdf->Cell(0, 8, $info, 0, 1);
}

$pdf->Ln(10);

// Terms and Conditions
$pdf->SetFont('helvetica', 'B', 10);
$pdf->Cell(0, 8, 'Terms and Conditions:', 0, 1, 'L');
$pdf->SetFont('helvetica', '', 8);

$terms = array(
    'This ticket is non-transferable and non-refundable',
    'Cancellation charges apply as per company policy',
    'The company reserves the right to change schedule without prior notice',
    'Passengers are responsible for their luggage',
    'Smoking and alcohol consumption is strictly prohibited'
);

foreach ($terms as $term) {
    $pdf->Cell(10, 6, '•', 0, 0);
    $pdf->Cell(0, 6, $term, 0, 1);
}

// Output PDF
$pdf->Output('ticket_' . $booking['booking_number'] . '.pdf', 'D');
?> 