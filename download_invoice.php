<?php
require_once("../includes/auth_check.php");
require_once("../config/db.php");

$booking_id = isset($_GET['booking_id']) ? intval($_GET['booking_id']) : 0;
if (!$booking_id) {
    http_response_code(400);
    exit('Invalid booking id');
}

// Fetch booking and related user/train info
$stmt = $conn->prepare("SELECT b.*, u.email as user_email, u.name as user_name, t.train_name, t.from_city, t.to_city, t.price FROM bookings b JOIN users u ON b.user_id = u.id JOIN trains t ON b.train_id = t.id WHERE b.id = ? LIMIT 1");
$stmt->bind_param("i", $booking_id);
$stmt->execute();
$result = $stmt->get_result();
if (!$result || $result->num_rows === 0) {
    http_response_code(404);
    exit('Booking not found');
}
$booking = $result->fetch_assoc();

// Authorization: allow owner or admin
if (!isset($_SESSION['admin_id']) && (!isset($_SESSION['user_id']) || $_SESSION['user_id'] != $booking['user_id'])) {
    http_response_code(403);
    exit('Unauthorized');
}

// Prepare invoice data for template
$invoice_booking = $booking;

// Render HTML from template
ob_start();
include __DIR__ . '/../invoice/invoice_template.php';
$html = ob_get_clean();

// Try to generate PDF using Dompdf if available
$autoload = __DIR__ . '/../vendor/autoload.php';
if (file_exists($autoload)) {
    require_once $autoload;
    if (class_exists('\Dompdf\Dompdf')) {
        try {
            $dompdf = new \Dompdf\Dompdf();
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();

            $filename = 'invoice_' . $booking_id . '.pdf';
            // Force download
            $dompdf->stream($filename, array('Attachment' => 1));
            exit();
        } catch (Exception $e) {
            // Fallback to HTML output
            error_log('Dompdf error: ' . $e->getMessage());
        }
    }
}

// Fallback: output HTML (user can print/save as PDF)
header('Content-Type: text/html; charset=utf-8');
echo $html;
exit();
?>
