<?php
include_once('../controller/config.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $std_id = $_POST['std_id'];
    $slots = json_decode($_POST['slots'], true); // slot IDs

    $get_index = selectOne('student', ['id' => $std_id]);
    $std_index = $get_index['index_number'];

    if (!empty($slots)) {
        // Get previously booked slot IDs for this student
        $placeholders = implode(',', array_fill(0, count($slots), '?'));
        $types = str_repeat('i', count($slots));
        $query = "SELECT id FROM timetable WHERE booked = ? AND id IN ($placeholders)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('s' . $types, $std_index, ...$slots);
        $stmt->execute();
        $result = $stmt->get_result();

        $alreadyBookedIds = [];
        while ($row = $result->fetch_assoc()) {
            $alreadyBookedIds[] = $row['id'];
        }
        $stmt->close();

        // Determine if user already booked all slots
        if (count($alreadyBookedIds) === count($slots)) {
            echo json_encode(['success' => false, 'status' => 'already_all']);
            exit;
        }

        // Proceed to update slots that are NOT already booked
        $newSlotIds = array_diff($slots, $alreadyBookedIds);

        if (!empty($newSlotIds)) {
            $placeholders2 = implode(',', array_fill(0, count($newSlotIds), '?'));
            $types2 = str_repeat('i', count($newSlotIds));
            $query2 = "UPDATE timetable SET booked = ? WHERE id IN ($placeholders2)";
            $stmt2 = $conn->prepare($query2);
            $stmt2->bind_param('s' . $types2, $std_index, ...$newSlotIds);
            $stmt2->execute();
            $affected = $stmt2->affected_rows;
            $stmt2->close();

            echo json_encode([
                'success' => true,
                'status' => (count($alreadyBookedIds) > 0) ? 'partial' : 'new'
            ]);
            exit;
        }

        // Fallback
        echo json_encode(['success' => false, 'message' => 'No valid slots to book.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'No slots received']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request']);
}
