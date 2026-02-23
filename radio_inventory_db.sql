-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Waktu pembuatan: 23 Feb 2026 pada 07.19
-- Versi server: 8.0.30
-- Versi PHP: 8.4.14

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Basis data: `radio_inventory_db`
--

DELIMITER $$
--
-- Prosedur
--
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_activate_user` (IN `p_user_id` INT, OUT `p_status` VARCHAR(50))  READS SQL DATA BEGIN
    DECLARE v_row_count INT DEFAULT 0;
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        SET p_status = 'ERROR: Activation failed';
    END;

    UPDATE users SET is_active = TRUE WHERE id = p_user_id;
    SET v_row_count = ROW_COUNT();

    IF v_row_count > 0 THEN
        SET p_status = 'SUCCESS';
    ELSE
        SET p_status = 'ERROR: User not found';
    END IF;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_borrow_equipment` (IN `p_borrower_id` INT, IN `p_officer_id` INT, IN `p_equipment_ids` VARCHAR(500), IN `p_notes` TEXT, OUT `p_transaction_code` VARCHAR(50), OUT `p_status` VARCHAR(50))  MODIFIES SQL DATA BEGIN
    DECLARE v_equipment_id INT DEFAULT 0;
    DECLARE v_status_available INT DEFAULT 0;
    DECLARE v_status_borrowed INT DEFAULT 0;
    DECLARE v_transaction_id INT DEFAULT 0;
    DECLARE v_counter INT DEFAULT 1;
    DECLARE v_total_items INT DEFAULT 0;
    DECLARE v_current_id VARCHAR(10) DEFAULT '';
    DECLARE v_error INT DEFAULT 0;

    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        SET v_error = 1;
        ROLLBACK;
        SET p_status = 'ERROR: Transaction failed';
    END;

    START TRANSACTION;

    -- Get status IDs
    SELECT id INTO v_status_available
    FROM equipment_statuses
    WHERE status_code = 'AVAILABLE'
    LIMIT 1;

    SELECT id INTO v_status_borrowed
    FROM equipment_statuses
    WHERE status_code = 'BORROWED'
    LIMIT 1;

    -- Generate transaction code
    SET p_transaction_code = CONCAT('BRW-', DATE_FORMAT(NOW(), '%Y%m%d%H%i%s'));

    -- Insert borrowing transaction header
    INSERT INTO borrowing_transactions (transaction_code, borrower_id, officer_id, borrow_date, status, notes)
    VALUES (p_transaction_code, p_borrower_id, p_officer_id, NOW(), 'borrowed', p_notes);

    SET v_transaction_id = LAST_INSERT_ID();

    -- Calculate total items
    SET v_total_items = (LENGTH(p_equipment_ids) - LENGTH(REPLACE(p_equipment_ids, ',', '')) + 1);

    -- Process each equipment
    process_loop: WHILE v_counter <= v_total_items DO
        SET v_current_id = TRIM(SUBSTRING_INDEX(SUBSTRING_INDEX(p_equipment_ids, ',', v_counter), ',', -1));
        SET v_equipment_id = CAST(v_current_id AS UNSIGNED);

        -- Check if equipment is available
        IF NOT EXISTS (
            SELECT 1 FROM equipment
            WHERE id = v_equipment_id AND status_id = v_status_available
        ) THEN
            SET v_error = 1;
            SET p_status = CONCAT('ERROR: Equipment ID ', v_equipment_id, ' is not available');
            SET p_transaction_code = NULL;
            ROLLBACK;
            LEAVE process_loop;
        END IF;

        -- Insert borrowing detail
        INSERT INTO borrowing_details (transaction_id, equipment_id, borrowed_condition)
        VALUES (v_transaction_id, v_equipment_id, 'good');

        -- Update equipment status to borrowed
        UPDATE equipment
        SET status_id = v_status_borrowed
        WHERE id = v_equipment_id;

        SET v_counter = v_counter + 1;
    END WHILE process_loop;

    -- Commit if no error
    IF v_error = 0 THEN
        COMMIT;
        SET p_status = 'SUCCESS';
    END IF;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_check_equipment_availability` (IN `p_equipment_ids` VARCHAR(500), OUT `p_all_available` BOOLEAN, OUT `p_unavailable_items` TEXT)  READS SQL DATA BEGIN
    DECLARE v_equipment_id INT DEFAULT 0;
    DECLARE v_status_available INT DEFAULT 0;
    DECLARE v_counter INT DEFAULT 1;
    DECLARE v_total_items INT DEFAULT 0;
    DECLARE v_current_id VARCHAR(10) DEFAULT '';
    DECLARE v_equipment_code VARCHAR(50) DEFAULT '';
    DECLARE v_equipment_status VARCHAR(50) DEFAULT '';
    DECLARE v_unavailable_list TEXT DEFAULT '';
    DECLARE v_available_count INT DEFAULT 0;

    -- Get AVAILABLE status ID
    SELECT id INTO v_status_available
    FROM equipment_statuses
    WHERE status_code = 'AVAILABLE'
    LIMIT 1;

    -- Calculate total items
    SET v_total_items = (LENGTH(p_equipment_ids) - LENGTH(REPLACE(p_equipment_ids, ',', '')) + 1);

    -- Check each equipment
    WHILE v_counter <= v_total_items DO
        SET v_current_id = TRIM(SUBSTRING_INDEX(SUBSTRING_INDEX(p_equipment_ids, ',', v_counter), ',', -1));
        SET v_equipment_id = CAST(v_current_id AS UNSIGNED);

        -- Get equipment details
        SELECT
            e.code,
            es.status_name
        INTO
            v_equipment_code,
            v_equipment_status
        FROM equipment e
        JOIN equipment_statuses es ON e.status_id = es.id
        WHERE e.id = v_equipment_id
        LIMIT 1;

        -- Check if equipment is available
        IF EXISTS (
            SELECT 1 FROM equipment
            WHERE id = v_equipment_id AND status_id = v_status_available
        ) THEN
            SET v_available_count = v_available_count + 1;
        ELSE
            -- Add to unavailable list
            IF v_unavailable_list = '' THEN
                SET v_unavailable_list = CONCAT(v_equipment_code, ' (Status: ', v_equipment_status, ')');
            ELSE
                SET v_unavailable_list = CONCAT(v_unavailable_list, ', ', v_equipment_code, ' (Status: ', v_equipment_status, ')');
            END IF;
        END IF;

        SET v_counter = v_counter + 1;
    END WHILE;

    -- Set output parameters
    IF v_available_count = v_total_items THEN
        SET p_all_available = TRUE;
        SET p_unavailable_items = NULL;
    ELSE
        SET p_all_available = FALSE;
        SET p_unavailable_items = v_unavailable_list;
    END IF;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_generate_report` (IN `p_report_type` VARCHAR(50), IN `p_start_date` DATE, IN `p_end_date` DATE)  READS SQL DATA BEGIN
    IF p_report_type = 'borrowing' THEN
        SELECT
            bt.transaction_code,
            u.name AS borrower_name,
            u.nik,
            o.name AS officer_name,
            bt.borrow_date,
            bt.status,
            GROUP_CONCAT(e.code SEPARATOR ', ') AS equipment_codes
        FROM borrowing_transactions bt
        JOIN users u ON bt.borrower_id = u.id
        JOIN users o ON bt.officer_id = o.id
        JOIN borrowing_details bd ON bt.id = bd.transaction_id
        JOIN equipment e ON bd.equipment_id = e.id
        WHERE DATE(bt.borrow_date) BETWEEN p_start_date AND p_end_date
        GROUP BY bt.id, bt.transaction_code, u.name, u.nik, o.name, bt.borrow_date, bt.status
        ORDER BY bt.borrow_date DESC;

    ELSEIF p_report_type = 'return' THEN
        SELECT
            rt.transaction_code,
            bt.transaction_code AS borrow_code,
            u.name AS borrower_name,
            o.name AS receiver_officer,
            rt.return_date,
            rt.status,
            GROUP_CONCAT(
                CONCAT(e.code, ' (', rd.returned_condition, ')')
                SEPARATOR ', '
            ) AS equipment_status
        FROM return_transactions rt
        JOIN borrowing_transactions bt ON rt.borrowing_transaction_id = bt.id
        JOIN users u ON bt.borrower_id = u.id
        JOIN users o ON rt.receiver_officer_id = o.id
        JOIN return_details rd ON rt.id = rd.return_transaction_id
        JOIN equipment e ON rd.equipment_id = e.id
        WHERE DATE(rt.return_date) BETWEEN p_start_date AND p_end_date
        GROUP BY rt.id, rt.transaction_code, bt.transaction_code, u.name, o.name, rt.return_date, rt.status
        ORDER BY rt.return_date DESC;

    ELSEIF p_report_type = 'damage' THEN
        SELECT
            e.code AS equipment_code,
            e.name AS equipment_name,
            et.name AS equipment_type,
            rd.returned_condition,
            rd.damage_description,
            rt.return_date,
            u.name AS borrower_name
        FROM return_details rd
        JOIN equipment e ON rd.equipment_id = e.id
        JOIN equipment_types et ON e.type_id = et.id
        JOIN return_transactions rt ON rd.return_transaction_id = rt.id
        JOIN borrowing_transactions bt ON rt.borrowing_transaction_id = bt.id
        JOIN users u ON bt.borrower_id = u.id
        WHERE rd.is_damaged = TRUE
        AND DATE(rt.return_date) BETWEEN p_start_date AND p_end_date
        ORDER BY rt.return_date DESC;

    ELSEIF p_report_type = 'inventory' THEN
        SELECT
            e.code,
            e.name,
            et.name AS type,
            es.status_name AS status,
            e.condition_notes,
            e.updated_at
        FROM equipment e
        JOIN equipment_types et ON e.type_id = et.id
        JOIN equipment_statuses es ON e.status_id = es.id
        ORDER BY et.name, e.code;
    END IF;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_get_equipment_status_summary` ()  READS SQL DATA BEGIN
    SELECT
        es.status_name,
        et.name AS equipment_type,
        COUNT(e.id) AS total_count
    FROM equipment e
    JOIN equipment_statuses es ON e.status_id = es.id
    JOIN equipment_types et ON e.type_id = et.id
    GROUP BY es.status_name, et.name
    ORDER BY es.status_name, et.name;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_get_user_activity_summary` (IN `p_user_id` INT, IN `p_start_date` DATE, IN `p_end_date` DATE)  READS SQL DATA BEGIN
    -- Summary statistics
    SELECT
        u.id AS user_id,
        u.nik,
        u.name,
        u.email,
        r.name AS role_name,
        COUNT(DISTINCT bt.id) AS total_borrowings,
        COUNT(DISTINCT CASE WHEN bt.status = 'borrowed' THEN bt.id END) AS active_borrowings,
        COUNT(DISTINCT CASE WHEN bt.status = 'returned' THEN bt.id END) AS returned_borrowings,
        COUNT(bd.id) AS total_items_borrowed,
        COUNT(DISTINCT CASE WHEN rd.is_damaged = TRUE THEN rd.id END) AS damaged_items_count,
        MIN(bt.borrow_date) AS first_borrow_date,
        MAX(bt.borrow_date) AS last_borrow_date,
        ROUND(AVG(
            CASE
                WHEN rt.return_date IS NOT NULL
                THEN TIMESTAMPDIFF(HOUR, bt.borrow_date, rt.return_date)
                ELSE NULL
            END
        ), 2) AS avg_usage_hours
    FROM users u
    LEFT JOIN roles r ON u.role_id = r.id
    LEFT JOIN borrowing_transactions bt ON u.id = bt.borrower_id
        AND (p_start_date IS NULL OR DATE(bt.borrow_date) >= p_start_date)
        AND (p_end_date IS NULL OR DATE(bt.borrow_date) <= p_end_date)
    LEFT JOIN borrowing_details bd ON bt.id = bd.transaction_id
    LEFT JOIN return_transactions rt ON bt.id = rt.borrowing_transaction_id
    LEFT JOIN return_details rd ON rt.id = rd.return_transaction_id
    WHERE u.id = p_user_id
    GROUP BY u.id, u.nik, u.name, u.email, r.name;

    -- Detailed borrowing history
    SELECT
        bt.transaction_code,
        bt.borrow_date,
        rt.return_date,
        bt.status,
        GROUP_CONCAT(e.code SEPARATOR ', ') AS equipment_codes,
        GROUP_CONCAT(et.name SEPARATOR ', ') AS equipment_types,
        COUNT(bd.id) AS items_count,
        SUM(CASE WHEN rd.is_damaged = TRUE THEN 1 ELSE 0 END) AS damaged_count,
        CASE
            WHEN rt.return_date IS NOT NULL
            THEN TIMESTAMPDIFF(HOUR, bt.borrow_date, rt.return_date)
            ELSE TIMESTAMPDIFF(HOUR, bt.borrow_date, NOW())
        END AS usage_hours,
        o.name AS officer_name
    FROM borrowing_transactions bt
    JOIN borrowing_details bd ON bt.id = bd.transaction_id
    JOIN equipment e ON bd.equipment_id = e.id
    JOIN equipment_types et ON e.type_id = et.id
    JOIN users o ON bt.officer_id = o.id
    LEFT JOIN return_transactions rt ON bt.id = rt.borrowing_transaction_id
    LEFT JOIN return_details rd ON rt.id = rd.return_transaction_id AND e.id = rd.equipment_id
    WHERE bt.borrower_id = p_user_id
        AND (p_start_date IS NULL OR DATE(bt.borrow_date) >= p_start_date)
        AND (p_end_date IS NULL OR DATE(bt.borrow_date) <= p_end_date)
    GROUP BY bt.id, bt.transaction_code, bt.borrow_date, rt.return_date, bt.status, o.name
    ORDER BY bt.borrow_date DESC;

    -- Equipment type preferences
    SELECT
        et.name AS equipment_type,
        COUNT(bd.id) AS times_borrowed,
        ROUND(COUNT(bd.id) * 100.0 / (
            SELECT COUNT(*)
            FROM borrowing_details bd2
            JOIN borrowing_transactions bt2 ON bd2.transaction_id = bt2.id
            WHERE bt2.borrower_id = p_user_id
                AND (p_start_date IS NULL OR DATE(bt2.borrow_date) >= p_start_date)
                AND (p_end_date IS NULL OR DATE(bt2.borrow_date) <= p_end_date)
        ), 2) AS percentage
    FROM borrowing_transactions bt
    JOIN borrowing_details bd ON bt.id = bd.transaction_id
    JOIN equipment e ON bd.equipment_id = e.id
    JOIN equipment_types et ON e.type_id = et.id
    WHERE bt.borrower_id = p_user_id
        AND (p_start_date IS NULL OR DATE(bt.borrow_date) >= p_start_date)
        AND (p_end_date IS NULL OR DATE(bt.borrow_date) <= p_end_date)
    GROUP BY et.id, et.name
    ORDER BY times_borrowed DESC;
END$$

CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_return_equipment` (IN `p_borrowing_transaction_id` INT, IN `p_receiver_officer_id` INT, IN `p_equipment_id` INT, IN `p_condition` VARCHAR(50), IN `p_damage_description` TEXT, OUT `p_transaction_code` VARCHAR(50), OUT `p_status` VARCHAR(50))   BEGIN
    DECLARE v_status_available INT DEFAULT NULL;
    DECLARE v_status_damaged INT DEFAULT NULL;
    DECLARE v_status_lost INT DEFAULT NULL;
    DECLARE v_return_transaction_id INT DEFAULT 0;
    DECLARE v_is_damaged BOOLEAN DEFAULT FALSE;
    DECLARE v_exists INT DEFAULT 0;
    DECLARE v_status_target INT DEFAULT NULL;

    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        SET p_status = 'ERROR: Transaction failed';
    END;

    START TRANSACTION;

    SELECT COUNT(*) INTO v_exists
    FROM return_transactions
    WHERE borrowing_transaction_id = p_borrowing_transaction_id;

    SELECT id INTO v_status_available FROM equipment_statuses WHERE status_name = 'Available' LIMIT 1;
    SELECT id INTO v_status_damaged FROM equipment_statuses WHERE status_name = 'Damaged' LIMIT 1;
    SELECT id INTO v_status_lost FROM equipment_statuses WHERE status_name = 'Lost' LIMIT 1;

    IF v_status_available IS NULL OR v_status_damaged IS NULL OR v_status_lost IS NULL THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Equipment status master data missing';
    END IF;

    IF v_exists = 0 THEN
        SET p_transaction_code = CONCAT('RTN-', DATE_FORMAT(NOW(), '%Y%m%d%H%i%s'));
        INSERT INTO return_transactions (transaction_code, borrowing_transaction_id, receiver_officer_id, return_date, status)
        VALUES (p_transaction_code, p_borrowing_transaction_id, p_receiver_officer_id, CURDATE(), 'completed');
        SET v_return_transaction_id = LAST_INSERT_ID();
    ELSE
        SELECT id, transaction_code INTO v_return_transaction_id, p_transaction_code
        FROM return_transactions
        WHERE borrowing_transaction_id = p_borrowing_transaction_id
        LIMIT 1;
    END IF;

    SET v_is_damaged = IF(p_condition = 'damaged', TRUE, FALSE);

    INSERT INTO return_details (return_transaction_id, equipment_id, returned_condition, damage_description, is_damaged)
    VALUES (v_return_transaction_id, p_equipment_id, p_condition, p_damage_description, v_is_damaged);

    IF p_condition = 'damaged' THEN
        SET v_status_target = v_status_damaged;
    ELSEIF p_condition = 'lost' THEN
        SET v_status_target = v_status_lost;
    ELSE
        SET v_status_target = v_status_available;
    END IF;

    UPDATE equipment SET status_id = v_status_target WHERE id = p_equipment_id;

    IF NOT EXISTS (
        SELECT 1 FROM borrowing_details bd
        LEFT JOIN return_details rd ON bd.equipment_id = rd.equipment_id AND rd.return_transaction_id = v_return_transaction_id
        WHERE bd.transaction_id = p_borrowing_transaction_id AND rd.id IS NULL
    ) THEN
        UPDATE borrowing_transactions SET status = 'returned' WHERE id = p_borrowing_transaction_id;
    END IF;

    COMMIT;
    SET p_status = 'SUCCESS';
END$$

DELIMITER ;

-- --------------------------------------------------------

--
-- Struktur dari tabel `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `table_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `operation` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `record_id` bigint UNSIGNED DEFAULT NULL,
  `old_value` json DEFAULT NULL,
  `new_value` json DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `audit_logs`
--

INSERT INTO `audit_logs` (`id`, `user_id`, `table_name`, `operation`, `record_id`, `old_value`, `new_value`, `ip_address`, `created_at`) VALUES
(2, 6, 'borrowing_transactions', 'INSERT', NULL, NULL, '\"{\\\"_token\\\":\\\"fwXcudjS1bhFKee4XFjAWnFa95cTibeoFCN0Zq6r\\\",\\\"borrower_id\\\":\\\"4\\\",\\\"equipment_ids\\\":\\\"9,10,15,3\\\"}\"', '127.0.0.1', NULL),
(3, 6, 'return_transactions', 'INSERT', NULL, NULL, '\"{\\\"equipment_id\\\":\\\"9\\\",\\\"_token\\\":\\\"jzYI827UyiY0olC52SSkQ8m0NdXZ5l8zURV4fdKa\\\",\\\"borrowing_transaction_id\\\":\\\"3\\\",\\\"receiver_officer_id\\\":\\\"6\\\",\\\"condition\\\":\\\"good\\\"}\"', '127.0.0.1', NULL),
(4, 6, 'return_transactions', 'INSERT', NULL, NULL, '\"{\\\"equipment_id\\\":\\\"10\\\",\\\"_token\\\":\\\"RNoqvfw9g6tqLCwQNz4UcthbUnjYk5i1YtCsk94U\\\",\\\"borrowing_transaction_id\\\":\\\"3\\\",\\\"receiver_officer_id\\\":\\\"6\\\",\\\"condition\\\":\\\"good\\\"}\"', '127.0.0.1', NULL),
(5, 6, 'return_transactions', 'INSERT', NULL, NULL, '\"{\\\"_token\\\":\\\"IIf2uNf7yVb4ZYYReGYbN4Syjo2oYTbVHuzmp76O\\\",\\\"borrowing_transaction_id\\\":\\\"3\\\",\\\"receiver_officer_id\\\":\\\"6\\\"}\"', '127.0.0.1', NULL),
(6, 6, 'return_transactions', 'INSERT', NULL, NULL, '\"{\\\"_token\\\":\\\"IIf2uNf7yVb4ZYYReGYbN4Syjo2oYTbVHuzmp76O\\\",\\\"borrowing_transaction_id\\\":\\\"3\\\",\\\"receiver_officer_id\\\":\\\"6\\\",\\\"items\\\":{\\\"9\\\":{\\\"equipment_id\\\":\\\"9\\\",\\\"damage_description\\\":null,\\\"condition\\\":\\\"good\\\"},\\\"10\\\":{\\\"equipment_id\\\":\\\"10\\\",\\\"damage_description\\\":null,\\\"condition\\\":\\\"good\\\"},\\\"15\\\":{\\\"equipment_id\\\":\\\"15\\\",\\\"damage_description\\\":null,\\\"condition\\\":\\\"good\\\"},\\\"3\\\":{\\\"equipment_id\\\":\\\"3\\\",\\\"damage_description\\\":null,\\\"condition\\\":\\\"good\\\"}}}\"', '127.0.0.1', NULL),
(7, 6, 'users', 'INSERT', NULL, NULL, '\"{\\\"name\\\":\\\"Antarest\\\",\\\"nik\\\":\\\"31720605020009\\\",\\\"email\\\":\\\"antarest04@gmail.com\\\",\\\"phone\\\":\\\"089619456754\\\"}\"', '127.0.0.1', NULL),
(8, 6, 'users', 'INSERT', NULL, NULL, '\"{\\\"name\\\":\\\"Antarest\\\",\\\"nik\\\":\\\"31720605020009\\\",\\\"email\\\":\\\"antarest04@gmail.com\\\",\\\"phone\\\":\\\"089619456754\\\"}\"', '127.0.0.1', NULL),
(9, 5, 'users', 'UPDATE', 7, NULL, '\"{\\\"_token\\\":\\\"Iwy0LkV0UT11O5mT34Uu9GiL0iXyNoh8Gnhd8EFg\\\",\\\"_method\\\":\\\"PUT\\\",\\\"name\\\":\\\"Antarest\\\",\\\"nik\\\":\\\"31720605020009\\\",\\\"phone\\\":\\\"089619456754\\\",\\\"role_id\\\":\\\"4\\\"}\"', '127.0.0.1', NULL),
(10, 5, 'users', 'INSERT', NULL, NULL, '\"{\\\"action\\\":\\\"delete\\\",\\\"role_id\\\":null,\\\"reason\\\":\\\"Salah Akses\\\"}\"', '127.0.0.1', NULL),
(11, 5, 'users', 'INSERT', NULL, NULL, '\"{\\\"action\\\":\\\"delete\\\",\\\"role_id\\\":null,\\\"reason\\\":\\\"Salah Akses\\\"}\"', '127.0.0.1', NULL),
(12, 5, 'users', 'INSERT', NULL, NULL, '\"{\\\"action\\\":\\\"delete\\\",\\\"role_id\\\":null,\\\"reason\\\":\\\"Percobaan\\\"}\"', '127.0.0.1', NULL),
(13, 6, 'borrowing_transactions', 'INSERT', NULL, NULL, '\"{\\\"_token\\\":\\\"y2upTm7S80MCfWHAOtG0RnlGoMj0vxIkBbHcc5WE\\\",\\\"borrower_id\\\":\\\"4\\\",\\\"equipment_ids\\\":\\\"3,10,9,15\\\"}\"', '127.0.0.1', NULL),
(14, 6, 'return_transactions', 'INSERT', NULL, NULL, '\"{\\\"_token\\\":\\\"y2upTm7S80MCfWHAOtG0RnlGoMj0vxIkBbHcc5WE\\\",\\\"borrowing_transaction_id\\\":\\\"1\\\",\\\"receiver_officer_id\\\":\\\"6\\\",\\\"items\\\":{\\\"1\\\":{\\\"equipment_id\\\":\\\"1\\\",\\\"damage_description\\\":null,\\\"condition\\\":\\\"good\\\"},\\\"5\\\":{\\\"equipment_id\\\":\\\"5\\\",\\\"damage_description\\\":null,\\\"condition\\\":\\\"good\\\"},\\\"6\\\":{\\\"equipment_id\\\":\\\"6\\\",\\\"damage_description\\\":null,\\\"condition\\\":\\\"good\\\"},\\\"13\\\":{\\\"equipment_id\\\":\\\"13\\\",\\\"damage_description\\\":null,\\\"condition\\\":\\\"good\\\"}}}\"', '127.0.0.1', NULL),
(15, 6, 'return_transactions', 'INSERT', NULL, NULL, '\"{\\\"_token\\\":\\\"y2upTm7S80MCfWHAOtG0RnlGoMj0vxIkBbHcc5WE\\\",\\\"borrowing_transaction_id\\\":\\\"2\\\",\\\"receiver_officer_id\\\":\\\"6\\\",\\\"items\\\":{\\\"2\\\":{\\\"equipment_id\\\":\\\"2\\\",\\\"damage_description\\\":null,\\\"condition\\\":\\\"good\\\"},\\\"7\\\":{\\\"equipment_id\\\":\\\"7\\\",\\\"damage_description\\\":null,\\\"condition\\\":\\\"good\\\"},\\\"8\\\":{\\\"equipment_id\\\":\\\"8\\\",\\\"damage_description\\\":null,\\\"condition\\\":\\\"good\\\"},\\\"14\\\":{\\\"equipment_id\\\":\\\"14\\\",\\\"damage_description\\\":null,\\\"condition\\\":\\\"good\\\"}}}\"', '127.0.0.1', NULL),
(16, 6, 'return_transactions', 'INSERT', NULL, NULL, '\"{\\\"_token\\\":\\\"rQJKIwQH158bIMzRWl6qprPBBPO7FWXpD86dLjuj\\\",\\\"borrowing_transaction_id\\\":\\\"4\\\",\\\"receiver_officer_id\\\":\\\"6\\\",\\\"items\\\":{\\\"3\\\":{\\\"equipment_id\\\":\\\"3\\\",\\\"damage_description\\\":null,\\\"condition\\\":\\\"good\\\"},\\\"10\\\":{\\\"equipment_id\\\":\\\"10\\\",\\\"damage_description\\\":null,\\\"condition\\\":\\\"good\\\"},\\\"9\\\":{\\\"equipment_id\\\":\\\"9\\\",\\\"damage_description\\\":null,\\\"condition\\\":\\\"good\\\"},\\\"15\\\":{\\\"equipment_id\\\":\\\"15\\\",\\\"damage_description\\\":null,\\\"condition\\\":\\\"good\\\"}}}\"', '127.0.0.1', NULL),
(17, 6, 'borrowing_transactions', 'INSERT', NULL, NULL, '\"{\\\"_token\\\":\\\"rQJKIwQH158bIMzRWl6qprPBBPO7FWXpD86dLjuj\\\",\\\"borrower_id\\\":\\\"4\\\",\\\"equipment_ids\\\":\\\"3,9,10,15\\\"}\"', '127.0.0.1', NULL),
(18, 6, 'return_transactions', 'INSERT', NULL, NULL, '\"{\\\"_token\\\":\\\"rQJKIwQH158bIMzRWl6qprPBBPO7FWXpD86dLjuj\\\",\\\"borrowing_transaction_id\\\":\\\"5\\\",\\\"receiver_officer_id\\\":\\\"6\\\",\\\"items\\\":{\\\"3\\\":{\\\"equipment_id\\\":\\\"3\\\",\\\"damage_description\\\":null,\\\"condition\\\":\\\"good\\\"},\\\"9\\\":{\\\"equipment_id\\\":\\\"9\\\",\\\"damage_description\\\":\\\"Baterai sudah tidak dapat digunakan.\\\",\\\"condition\\\":\\\"damaged\\\",\\\"damage_photos\\\":[{}]},\\\"10\\\":{\\\"equipment_id\\\":\\\"10\\\",\\\"damage_description\\\":null,\\\"condition\\\":\\\"good\\\"},\\\"15\\\":{\\\"equipment_id\\\":\\\"15\\\",\\\"damage_description\\\":null,\\\"condition\\\":\\\"lost\\\"}},\\\"lost_form_scan\\\":{}}\"', '127.0.0.1', NULL),
(19, 5, 'equipment', 'UPDATE', 1, NULL, '\"{\\\"_token\\\":\\\"s3lrG5MfEAFzR8NsFshyDSgoe9l1LYUEe6JooZg0\\\",\\\"_method\\\":\\\"PUT\\\",\\\"code\\\":\\\"HT-001\\\",\\\"name\\\":\\\"Motorola GP338\\\",\\\"type_id\\\":\\\"1\\\",\\\"serial_number\\\":\\\"SN-HT-001\\\",\\\"purchase_date\\\":\\\"2024-01-15\\\",\\\"warranty_end\\\":\\\"2026-01-15\\\",\\\"location\\\":\\\"Gudang A\\\",\\\"status_id\\\":\\\"1\\\",\\\"description\\\":\\\"Handy Talky kondisi baik\\\",\\\"remove_image\\\":\\\"0\\\",\\\"image\\\":{}}\"', '127.0.0.1', NULL),
(20, 5, 'equipment', 'UPDATE', 2, NULL, '\"{\\\"_token\\\":\\\"s3lrG5MfEAFzR8NsFshyDSgoe9l1LYUEe6JooZg0\\\",\\\"_method\\\":\\\"PUT\\\",\\\"code\\\":\\\"HT-002\\\",\\\"name\\\":\\\"Motorola GP328\\\",\\\"type_id\\\":\\\"1\\\",\\\"serial_number\\\":\\\"SN-HT-002\\\",\\\"purchase_date\\\":\\\"2024-02-10\\\",\\\"warranty_end\\\":\\\"2026-02-10\\\",\\\"location\\\":\\\"Gudang A\\\",\\\"status_id\\\":\\\"1\\\",\\\"description\\\":\\\"Handy Talky kondisi baik\\\",\\\"remove_image\\\":\\\"0\\\",\\\"image\\\":{}}\"', '127.0.0.1', NULL),
(21, 5, 'equipment', 'UPDATE', 2, NULL, '\"{\\\"_token\\\":\\\"s3lrG5MfEAFzR8NsFshyDSgoe9l1LYUEe6JooZg0\\\",\\\"_method\\\":\\\"PUT\\\",\\\"code\\\":\\\"HT-002\\\",\\\"name\\\":\\\"Motorola GP328\\\",\\\"type_id\\\":\\\"1\\\",\\\"serial_number\\\":\\\"SN-HT-002\\\",\\\"purchase_date\\\":\\\"2024-02-10\\\",\\\"warranty_end\\\":\\\"2026-02-10\\\",\\\"location\\\":\\\"Gudang A\\\",\\\"status_id\\\":\\\"1\\\",\\\"description\\\":\\\"Handy Talky kondisi baik\\\",\\\"remove_image\\\":\\\"1\\\"}\"', '127.0.0.1', NULL),
(22, 5, 'equipment', 'UPDATE', 2, NULL, '\"{\\\"_token\\\":\\\"s3lrG5MfEAFzR8NsFshyDSgoe9l1LYUEe6JooZg0\\\",\\\"_method\\\":\\\"PUT\\\",\\\"code\\\":\\\"HT-002\\\",\\\"name\\\":\\\"Motorola GP328\\\",\\\"type_id\\\":\\\"1\\\",\\\"serial_number\\\":null,\\\"purchase_date\\\":\\\"2024-02-10\\\",\\\"warranty_end\\\":\\\"2026-02-10\\\",\\\"location\\\":null,\\\"status_id\\\":\\\"1\\\",\\\"description\\\":\\\"Handy Talky kondisi baik\\\",\\\"remove_image\\\":\\\"0\\\"}\"', '127.0.0.1', NULL),
(23, 5, 'equipment', 'INSERT', NULL, NULL, '\"{\\\"_token\\\":\\\"s3lrG5MfEAFzR8NsFshyDSgoe9l1LYUEe6JooZg0\\\",\\\"code\\\":\\\"HT-010\\\",\\\"name\\\":\\\"Motorola GP338\\\",\\\"type_id\\\":\\\"1\\\",\\\"serial_number\\\":null,\\\"status_id\\\":\\\"1\\\",\\\"purchase_date\\\":null,\\\"warranty_end\\\":null,\\\"location\\\":null,\\\"description\\\":\\\"Handy Talky digunakan untuk operasional.\\\"}\"', '127.0.0.1', NULL),
(24, 2, 'equipment', 'UPDATE', 2, NULL, '\"{\\\"_token\\\":\\\"NiM0htn4GPXy4AkogJsMtESJz2aoHnOEi8O15W2x\\\",\\\"_method\\\":\\\"PUT\\\",\\\"code\\\":\\\"HT-002\\\",\\\"name\\\":\\\"Motorola GP328\\\",\\\"type_id\\\":\\\"1\\\",\\\"serial_number\\\":\\\"SN-HT-002\\\",\\\"purchase_date\\\":\\\"2024-02-10\\\",\\\"warranty_end\\\":\\\"2026-02-10\\\",\\\"location\\\":\\\"Gudang A\\\",\\\"status_id\\\":\\\"1\\\",\\\"description\\\":\\\"Handy Talky kondisi baik\\\",\\\"remove_image\\\":\\\"0\\\",\\\"image\\\":{}}\"', '127.0.0.1', NULL),
(25, 5, 'equipment', 'UPDATE', 17, NULL, '\"{\\\"_token\\\":\\\"lSXKAvXwPZlB002bkE7Uid9Kq1f5wpWKArDLIy2f\\\",\\\"_method\\\":\\\"PUT\\\",\\\"code\\\":\\\"HT-010\\\",\\\"name\\\":\\\"Motorola GP338\\\",\\\"type_id\\\":\\\"1\\\",\\\"serial_number\\\":null,\\\"purchase_date\\\":null,\\\"warranty_end\\\":null,\\\"location\\\":null,\\\"status_id\\\":\\\"1\\\",\\\"description\\\":\\\"Handy Talky digunakan untuk operasional.\\\",\\\"remove_image\\\":\\\"0\\\",\\\"image\\\":{}}\"', '127.0.0.1', NULL),
(26, 5, 'equipment', 'UPDATE', 3, NULL, '\"{\\\"_token\\\":\\\"lSXKAvXwPZlB002bkE7Uid9Kq1f5wpWKArDLIy2f\\\",\\\"_method\\\":\\\"PUT\\\",\\\"code\\\":\\\"HT-003\\\",\\\"name\\\":\\\"Icom IC-V80\\\",\\\"type_id\\\":\\\"1\\\",\\\"serial_number\\\":\\\"SN-HT-003\\\",\\\"purchase_date\\\":\\\"2024-03-20\\\",\\\"warranty_end\\\":\\\"2026-03-20\\\",\\\"location\\\":\\\"Gudang A\\\",\\\"status_id\\\":\\\"1\\\",\\\"description\\\":\\\"Handy Talky kondisi baik\\\",\\\"remove_image\\\":\\\"0\\\",\\\"image\\\":{}}\"', '127.0.0.1', NULL),
(27, 2, 'equipment', 'UPDATE', 15, NULL, '\"{\\\"_token\\\":\\\"XpJqmI8FlnLPQ2B6xnSvluzqU50optDqV5G5p5tN\\\",\\\"_method\\\":\\\"PUT\\\",\\\"code\\\":\\\"TAB-003\\\",\\\"name\\\":\\\"Lenovo Tab M10\\\",\\\"type_id\\\":\\\"3\\\",\\\"serial_number\\\":\\\"SN-TAB-003\\\",\\\"purchase_date\\\":\\\"2024-08-10\\\",\\\"warranty_end\\\":\\\"2026-08-10\\\",\\\"location\\\":\\\"Kantor\\\",\\\"status_id\\\":\\\"4\\\",\\\"description\\\":\\\"Tablet untuk dokumentasi\\\",\\\"remove_image\\\":\\\"0\\\",\\\"image\\\":{}}\"', '127.0.0.1', NULL),
(28, 2, 'equipment', 'UPDATE', 15, NULL, '\"{\\\"_token\\\":\\\"XpJqmI8FlnLPQ2B6xnSvluzqU50optDqV5G5p5tN\\\",\\\"_method\\\":\\\"PUT\\\",\\\"code\\\":\\\"TAB-003\\\",\\\"name\\\":\\\"Lenovo Tab M10\\\",\\\"type_id\\\":\\\"3\\\",\\\"serial_number\\\":\\\"SN-TAB-003\\\",\\\"purchase_date\\\":\\\"2024-08-10\\\",\\\"warranty_end\\\":\\\"2026-08-10\\\",\\\"location\\\":\\\"Kantor\\\",\\\"status_id\\\":\\\"4\\\",\\\"description\\\":\\\"Tablet untuk dokumentasi\\\",\\\"remove_image\\\":\\\"1\\\"}\"', '127.0.0.1', NULL),
(29, 2, 'equipment', 'UPDATE', 15, NULL, '\"{\\\"_token\\\":\\\"XpJqmI8FlnLPQ2B6xnSvluzqU50optDqV5G5p5tN\\\",\\\"_method\\\":\\\"PUT\\\",\\\"code\\\":\\\"TAB-003\\\",\\\"name\\\":\\\"Lenovo Tab M10\\\",\\\"type_id\\\":\\\"3\\\",\\\"serial_number\\\":\\\"SN-TAB-003\\\",\\\"purchase_date\\\":\\\"2024-08-10\\\",\\\"warranty_end\\\":\\\"2026-08-10\\\",\\\"location\\\":\\\"Kantor\\\",\\\"status_id\\\":\\\"4\\\",\\\"description\\\":\\\"Tablet untuk dokumentasi\\\",\\\"remove_image\\\":\\\"0\\\",\\\"image\\\":{}}\"', '127.0.0.1', NULL),
(30, 2, 'equipment', 'UPDATE', 16, NULL, '\"{\\\"_token\\\":\\\"XpJqmI8FlnLPQ2B6xnSvluzqU50optDqV5G5p5tN\\\",\\\"_method\\\":\\\"PUT\\\",\\\"code\\\":\\\"TAB-004\\\",\\\"name\\\":\\\"Lenovo Tab M10\\\",\\\"type_id\\\":\\\"3\\\",\\\"serial_number\\\":\\\"SN-TAB-004\\\",\\\"purchase_date\\\":\\\"2024-08-10\\\",\\\"warranty_end\\\":\\\"2026-08-10\\\",\\\"location\\\":\\\"Kantor\\\",\\\"status_id\\\":\\\"1\\\",\\\"description\\\":\\\"Tablet untuk dokumentasi\\\",\\\"remove_image\\\":\\\"0\\\",\\\"image\\\":{}}\"', '127.0.0.1', NULL),
(31, 2, 'equipment', 'UPDATE', 9, NULL, '\"{\\\"_token\\\":\\\"XpJqmI8FlnLPQ2B6xnSvluzqU50optDqV5G5p5tN\\\",\\\"_method\\\":\\\"PUT\\\",\\\"code\\\":\\\"BAT-005\\\",\\\"name\\\":\\\"Battery Pack 1800mAh\\\",\\\"type_id\\\":\\\"2\\\",\\\"serial_number\\\":\\\"SN-BAT-005\\\",\\\"purchase_date\\\":\\\"2024-06-01\\\",\\\"warranty_end\\\":\\\"2025-06-01\\\",\\\"location\\\":\\\"Gudang B\\\",\\\"status_id\\\":\\\"3\\\",\\\"description\\\":\\\"Baterai untuk HT Icom\\\",\\\"remove_image\\\":\\\"0\\\",\\\"image\\\":{}}\"', '127.0.0.1', NULL),
(32, 2, 'equipment', 'UPDATE', 10, NULL, '\"{\\\"_token\\\":\\\"XpJqmI8FlnLPQ2B6xnSvluzqU50optDqV5G5p5tN\\\",\\\"_method\\\":\\\"PUT\\\",\\\"code\\\":\\\"BAT-006\\\",\\\"name\\\":\\\"Battery Pack 1800mAh\\\",\\\"type_id\\\":\\\"2\\\",\\\"serial_number\\\":\\\"SN-BAT-006\\\",\\\"purchase_date\\\":\\\"2024-06-01\\\",\\\"warranty_end\\\":\\\"2025-06-01\\\",\\\"location\\\":\\\"Gudang B\\\",\\\"status_id\\\":\\\"1\\\",\\\"description\\\":\\\"Baterai untuk HT Icom\\\",\\\"remove_image\\\":\\\"0\\\",\\\"image\\\":{}}\"', '127.0.0.1', NULL),
(33, 2, 'equipment', 'UPDATE', 11, NULL, '\"{\\\"_token\\\":\\\"XpJqmI8FlnLPQ2B6xnSvluzqU50optDqV5G5p5tN\\\",\\\"_method\\\":\\\"PUT\\\",\\\"code\\\":\\\"BAT-007\\\",\\\"name\\\":\\\"Battery Pack 2200mAh\\\",\\\"type_id\\\":\\\"2\\\",\\\"serial_number\\\":\\\"SN-BAT-007\\\",\\\"purchase_date\\\":\\\"2024-06-15\\\",\\\"warranty_end\\\":\\\"2025-06-15\\\",\\\"location\\\":\\\"Gudang B\\\",\\\"status_id\\\":\\\"1\\\",\\\"description\\\":\\\"Baterai untuk HT Yaesu\\\",\\\"remove_image\\\":\\\"0\\\",\\\"image\\\":{}}\"', '127.0.0.1', NULL),
(34, 2, 'equipment', 'UPDATE', 12, NULL, '\"{\\\"_token\\\":\\\"XpJqmI8FlnLPQ2B6xnSvluzqU50optDqV5G5p5tN\\\",\\\"_method\\\":\\\"PUT\\\",\\\"code\\\":\\\"BAT-008\\\",\\\"name\\\":\\\"Battery Pack 2200mAh\\\",\\\"type_id\\\":\\\"2\\\",\\\"serial_number\\\":\\\"SN-BAT-008\\\",\\\"purchase_date\\\":\\\"2024-06-15\\\",\\\"warranty_end\\\":\\\"2025-06-15\\\",\\\"location\\\":\\\"Gudang B\\\",\\\"status_id\\\":\\\"1\\\",\\\"description\\\":\\\"Baterai untuk HT Yaesu\\\",\\\"remove_image\\\":\\\"0\\\",\\\"image\\\":{}}\"', '127.0.0.1', NULL),
(35, 2, 'equipment', 'UPDATE', 5, NULL, '\"{\\\"_token\\\":\\\"XpJqmI8FlnLPQ2B6xnSvluzqU50optDqV5G5p5tN\\\",\\\"_method\\\":\\\"PUT\\\",\\\"code\\\":\\\"BAT-001\\\",\\\"name\\\":\\\"Battery Pack 2000mAh\\\",\\\"type_id\\\":\\\"2\\\",\\\"serial_number\\\":\\\"SN-BAT-001\\\",\\\"purchase_date\\\":\\\"2024-05-10\\\",\\\"warranty_end\\\":\\\"2025-05-10\\\",\\\"location\\\":\\\"Gudang B\\\",\\\"status_id\\\":\\\"1\\\",\\\"description\\\":\\\"Baterai untuk HT Motorola\\\",\\\"remove_image\\\":\\\"0\\\",\\\"image\\\":{}}\"', '127.0.0.1', NULL),
(36, 2, 'equipment', 'UPDATE', 6, NULL, '\"{\\\"_token\\\":\\\"XpJqmI8FlnLPQ2B6xnSvluzqU50optDqV5G5p5tN\\\",\\\"_method\\\":\\\"PUT\\\",\\\"code\\\":\\\"BAT-002\\\",\\\"name\\\":\\\"Battery Pack 2000mAh\\\",\\\"type_id\\\":\\\"2\\\",\\\"serial_number\\\":\\\"SN-BAT-002\\\",\\\"purchase_date\\\":\\\"2024-05-10\\\",\\\"warranty_end\\\":\\\"2025-05-10\\\",\\\"location\\\":\\\"Gudang B\\\",\\\"status_id\\\":\\\"1\\\",\\\"description\\\":\\\"Baterai untuk HT Motorola\\\",\\\"remove_image\\\":\\\"0\\\",\\\"image\\\":{}}\"', '127.0.0.1', NULL),
(37, 2, 'equipment', 'UPDATE', 7, NULL, '\"{\\\"_token\\\":\\\"XpJqmI8FlnLPQ2B6xnSvluzqU50optDqV5G5p5tN\\\",\\\"_method\\\":\\\"PUT\\\",\\\"code\\\":\\\"BAT-003\\\",\\\"name\\\":\\\"Battery Pack 2000mAh\\\",\\\"type_id\\\":\\\"2\\\",\\\"serial_number\\\":\\\"SN-BAT-003\\\",\\\"purchase_date\\\":\\\"2024-05-10\\\",\\\"warranty_end\\\":\\\"2025-05-10\\\",\\\"location\\\":\\\"Gudang B\\\",\\\"status_id\\\":\\\"1\\\",\\\"description\\\":\\\"Baterai untuk HT Motorola\\\",\\\"remove_image\\\":\\\"0\\\",\\\"image\\\":{}}\"', '127.0.0.1', NULL),
(38, 2, 'equipment', 'UPDATE', 8, NULL, '\"{\\\"_token\\\":\\\"XpJqmI8FlnLPQ2B6xnSvluzqU50optDqV5G5p5tN\\\",\\\"_method\\\":\\\"PUT\\\",\\\"code\\\":\\\"BAT-004\\\",\\\"name\\\":\\\"Battery Pack 2000mAh\\\",\\\"type_id\\\":\\\"2\\\",\\\"serial_number\\\":\\\"SN-BAT-004\\\",\\\"purchase_date\\\":\\\"2024-05-10\\\",\\\"warranty_end\\\":\\\"2025-05-10\\\",\\\"location\\\":\\\"Gudang B\\\",\\\"status_id\\\":\\\"1\\\",\\\"description\\\":\\\"Baterai untuk HT Motorola\\\",\\\"remove_image\\\":\\\"0\\\",\\\"image\\\":{}}\"', '127.0.0.1', NULL),
(39, 2, 'equipment', 'UPDATE', 4, NULL, '\"{\\\"_token\\\":\\\"XpJqmI8FlnLPQ2B6xnSvluzqU50optDqV5G5p5tN\\\",\\\"_method\\\":\\\"PUT\\\",\\\"code\\\":\\\"HT-004\\\",\\\"name\\\":\\\"Yaesu VX-6R\\\",\\\"type_id\\\":\\\"1\\\",\\\"serial_number\\\":\\\"SN-HT-004\\\",\\\"purchase_date\\\":\\\"2024-04-05\\\",\\\"warranty_end\\\":\\\"2026-04-05\\\",\\\"location\\\":\\\"Gudang A\\\",\\\"status_id\\\":\\\"1\\\",\\\"description\\\":\\\"Handy Talky waterproof\\\",\\\"remove_image\\\":\\\"0\\\",\\\"image\\\":{}}\"', '127.0.0.1', NULL),
(40, 2, 'equipment', 'UPDATE', 13, NULL, '\"{\\\"_token\\\":\\\"XpJqmI8FlnLPQ2B6xnSvluzqU50optDqV5G5p5tN\\\",\\\"_method\\\":\\\"PUT\\\",\\\"code\\\":\\\"TAB-001\\\",\\\"name\\\":\\\"Samsung Galaxy Tab A8\\\",\\\"type_id\\\":\\\"3\\\",\\\"serial_number\\\":\\\"SN-TAB-001\\\",\\\"purchase_date\\\":\\\"2024-07-01\\\",\\\"warranty_end\\\":\\\"2026-07-01\\\",\\\"location\\\":\\\"Kantor\\\",\\\"status_id\\\":\\\"1\\\",\\\"description\\\":\\\"Tablet untuk monitoring lapangan\\\",\\\"remove_image\\\":\\\"0\\\",\\\"image\\\":{}}\"', '127.0.0.1', NULL),
(41, 2, 'equipment', 'UPDATE', 14, NULL, '\"{\\\"_token\\\":\\\"XpJqmI8FlnLPQ2B6xnSvluzqU50optDqV5G5p5tN\\\",\\\"_method\\\":\\\"PUT\\\",\\\"code\\\":\\\"TAB-002\\\",\\\"name\\\":\\\"Samsung Galaxy Tab A8\\\",\\\"type_id\\\":\\\"3\\\",\\\"serial_number\\\":\\\"SN-TAB-002\\\",\\\"purchase_date\\\":\\\"2024-07-01\\\",\\\"warranty_end\\\":\\\"2026-07-01\\\",\\\"location\\\":\\\"Kantor\\\",\\\"status_id\\\":\\\"1\\\",\\\"description\\\":\\\"Tablet untuk monitoring lapangan\\\",\\\"remove_image\\\":\\\"0\\\",\\\"image\\\":{}}\"', '127.0.0.1', NULL),
(42, 6, 'borrowing_transactions', 'INSERT', NULL, NULL, '\"{\\\"_token\\\":\\\"05Wbu1eyzq4yamr62mMXvNR2gQAe6732M3pNZNQD\\\",\\\"borrower_id\\\":\\\"4\\\",\\\"equipment_ids\\\":\\\"14,4,8,7\\\"}\"', '127.0.0.1', NULL),
(43, 6, 'return_transactions', 'INSERT', NULL, NULL, '\"{\\\"_token\\\":\\\"05Wbu1eyzq4yamr62mMXvNR2gQAe6732M3pNZNQD\\\",\\\"borrowing_transaction_id\\\":\\\"6\\\",\\\"receiver_officer_id\\\":\\\"6\\\",\\\"items\\\":{\\\"14\\\":{\\\"equipment_id\\\":\\\"14\\\",\\\"damage_description\\\":null,\\\"condition\\\":\\\"good\\\"},\\\"4\\\":{\\\"equipment_id\\\":\\\"4\\\",\\\"damage_description\\\":null,\\\"condition\\\":\\\"good\\\"},\\\"8\\\":{\\\"equipment_id\\\":\\\"8\\\",\\\"damage_description\\\":null,\\\"condition\\\":\\\"good\\\"},\\\"7\\\":{\\\"equipment_id\\\":\\\"7\\\",\\\"damage_description\\\":null,\\\"condition\\\":\\\"good\\\"}}}\"', '127.0.0.1', NULL),
(44, 5, 'users', 'UPDATE', 4, NULL, '\"{\\\"_token\\\":\\\"4ntzNSPWhmT4TnrzdEDgsPeTDm4rKI5VZJaedPoo\\\",\\\"_method\\\":\\\"PUT\\\",\\\"name\\\":\\\"Hafidz Nurul\\\",\\\"nik\\\":\\\"3322070009000046\\\",\\\"phone\\\":\\\"081234567804\\\",\\\"role_id\\\":\\\"4\\\",\\\"is_active\\\":\\\"1\\\"}\"', '127.0.0.1', NULL),
(45, 5, 'users', 'UPDATE', 2, NULL, '\"{\\\"_token\\\":\\\"4ntzNSPWhmT4TnrzdEDgsPeTDm4rKI5VZJaedPoo\\\",\\\"_method\\\":\\\"PUT\\\",\\\"name\\\":\\\"Cakrajiya Najmudin\\\",\\\"nik\\\":\\\"332207000903610014\\\",\\\"phone\\\":\\\"04684915928\\\",\\\"role_id\\\":\\\"2\\\",\\\"is_active\\\":\\\"1\\\"}\"', '127.0.0.1', NULL),
(46, 6, 'borrowing_transactions', 'INSERT', NULL, NULL, '\"{\\\"_token\\\":\\\"pZ4lSEppaZmWetJ123hpRMf7Eh2IFYTStK48a84g\\\",\\\"borrower_id\\\":\\\"4\\\",\\\"equipment_ids\\\":\\\"4,7,8,14\\\"}\"', '127.0.0.1', NULL),
(47, 6, 'users', 'INSERT', NULL, NULL, '\"{\\\"qr_text\\\":\\\"USER-4-4001-Pekerja System\\\"}\"', '127.0.0.1', NULL),
(48, 6, 'borrowing_transactions', 'INSERT', NULL, NULL, '\"{\\\"_token\\\":\\\"5RiIDKsusSfD8zZjRUyw8E2I9znzEWhH38BPXXd9\\\",\\\"borrower_id\\\":\\\"4\\\",\\\"equipment_ids\\\":\\\"13,6,5,17\\\"}\"', '127.0.0.1', NULL),
(49, 6, 'users', 'INSERT', NULL, NULL, '\"{\\\"qr_text\\\":\\\"USER-4-4001-Pekerja System\\\"}\"', '127.0.0.1', NULL),
(50, 6, 'users', 'INSERT', NULL, NULL, '\"{\\\"qr_text\\\":\\\"USER-4-4001-Pekerja System\\\"}\"', '127.0.0.1', NULL),
(51, 6, 'users', 'INSERT', NULL, NULL, '\"{\\\"qr_text\\\":\\\"USER-4-4001-Pekerja System\\\"}\"', '127.0.0.1', NULL),
(52, 6, 'return_transactions', 'INSERT', NULL, NULL, '\"{\\\"_token\\\":\\\"5RiIDKsusSfD8zZjRUyw8E2I9znzEWhH38BPXXd9\\\",\\\"borrowing_transaction_id\\\":\\\"7\\\",\\\"receiver_officer_id\\\":\\\"6\\\",\\\"items\\\":{\\\"4\\\":{\\\"equipment_id\\\":\\\"4\\\",\\\"damage_description\\\":null,\\\"condition\\\":\\\"good\\\"},\\\"7\\\":{\\\"equipment_id\\\":\\\"7\\\",\\\"damage_description\\\":null,\\\"condition\\\":\\\"good\\\"},\\\"8\\\":{\\\"equipment_id\\\":\\\"8\\\",\\\"damage_description\\\":null,\\\"condition\\\":\\\"good\\\"},\\\"14\\\":{\\\"equipment_id\\\":\\\"14\\\",\\\"damage_description\\\":null,\\\"condition\\\":\\\"good\\\"}}}\"', '127.0.0.1', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `borrowing_details`
--

CREATE TABLE `borrowing_details` (
  `id` bigint UNSIGNED NOT NULL,
  `transaction_id` bigint UNSIGNED NOT NULL,
  `equipment_id` bigint UNSIGNED NOT NULL,
  `borrowed_condition` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'good',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `borrowing_details`
--

INSERT INTO `borrowing_details` (`id`, `transaction_id`, `equipment_id`, `borrowed_condition`, `notes`, `created_at`) VALUES
(1, 1, 1, 'good', 'HT-001 kondisi baik', '2026-01-27 03:24:19'),
(2, 1, 5, 'good', 'BAT-001 full charge', '2026-01-27 03:24:19'),
(3, 1, 6, 'good', 'BAT-002 full charge', '2026-01-27 03:24:19'),
(4, 1, 13, 'good', 'TAB-001 lengkap dengan charger', '2026-01-27 03:24:19'),
(5, 2, 2, 'good', 'HT-002 kondisi baik', '2026-01-27 03:24:19'),
(6, 2, 7, 'good', 'BAT-003 full charge', '2026-01-27 03:24:19'),
(7, 2, 8, 'good', 'BAT-004 full charge', '2026-01-27 03:24:19'),
(8, 2, 14, 'good', 'TAB-002 lengkap dengan charger', '2026-01-27 03:24:19'),
(9, 3, 9, 'good', 'Shift: Pagi', '2026-02-08 01:21:26'),
(10, 3, 10, 'good', 'Shift: Pagi', '2026-02-08 01:21:27'),
(11, 3, 15, 'good', 'Shift: Pagi', '2026-02-08 01:21:27'),
(12, 3, 3, 'good', 'Shift: Pagi', '2026-02-08 01:21:27'),
(13, 4, 3, 'good', 'Shift: Pagi', '2026-02-10 02:24:55'),
(14, 4, 10, 'good', 'Shift: Pagi', '2026-02-10 02:24:55'),
(15, 4, 9, 'good', 'Shift: Pagi', '2026-02-10 02:24:55'),
(16, 4, 15, 'good', 'Shift: Pagi', '2026-02-10 02:24:55'),
(17, 5, 3, 'good', 'Shift: Pagi', '2026-02-11 01:50:10'),
(18, 5, 9, 'good', 'Shift: Pagi', '2026-02-11 01:50:10'),
(19, 5, 10, 'good', 'Shift: Pagi', '2026-02-11 01:50:10'),
(20, 5, 15, 'good', 'Shift: Pagi', '2026-02-11 01:50:10'),
(21, 6, 14, 'good', 'Shift: Pagi', '2026-02-19 06:38:49'),
(22, 6, 4, 'good', 'Shift: Pagi', '2026-02-19 06:38:49'),
(23, 6, 8, 'good', 'Shift: Pagi', '2026-02-19 06:38:49'),
(24, 6, 7, 'good', 'Shift: Pagi', '2026-02-19 06:38:49'),
(25, 7, 4, 'good', 'Shift: Pagi', '2026-02-22 06:55:19'),
(26, 7, 7, 'good', 'Shift: Pagi', '2026-02-22 06:55:19'),
(27, 7, 8, 'good', 'Shift: Pagi', '2026-02-22 06:55:19'),
(28, 7, 14, 'good', 'Shift: Pagi', '2026-02-22 06:55:19'),
(29, 8, 13, 'good', 'Shift: Pagi', '2026-02-23 03:48:37'),
(30, 8, 6, 'good', 'Shift: Pagi', '2026-02-23 03:48:37'),
(31, 8, 5, 'good', 'Shift: Pagi', '2026-02-23 03:48:37'),
(32, 8, 17, 'good', 'Shift: Pagi', '2026-02-23 03:48:37');

-- --------------------------------------------------------

--
-- Struktur dari tabel `borrowing_transactions`
--

CREATE TABLE `borrowing_transactions` (
  `id` bigint UNSIGNED NOT NULL,
  `transaction_code` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `borrower_id` bigint UNSIGNED NOT NULL,
  `officer_id` bigint UNSIGNED NOT NULL,
  `borrow_date` date NOT NULL,
  `borrow_time` time DEFAULT NULL,
  `expected_return_date` date NOT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'borrowed',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `borrowing_transactions`
--

INSERT INTO `borrowing_transactions` (`id`, `transaction_code`, `borrower_id`, `officer_id`, `borrow_date`, `borrow_time`, `expected_return_date`, `status`, `notes`, `created_at`, `updated_at`) VALUES
(1, 'BRW-2026-001', 4, 3, '2026-01-20', '10:24:19', '2026-01-27', 'returned', 'Peminjaman untuk kegiatan lapangan zona A', '2026-01-27 03:24:19', '2026-01-27 03:24:19'),
(2, 'BRW-2026-002', 4, 3, '2026-01-21', '10:24:19', '2026-01-28', 'returned', 'Peminjaman untuk monitoring zona B', '2026-01-27 03:24:19', '2026-01-27 03:24:19'),
(3, 'BRW-2026-003', 4, 6, '2026-02-08', '08:21:26', '2026-02-09', 'returned', NULL, '2026-02-08 01:21:26', '2026-02-08 01:21:26'),
(4, 'BRW-2026-004', 4, 6, '2026-02-10', '09:24:55', '2026-02-11', 'returned', NULL, '2026-02-10 02:24:55', '2026-02-10 02:24:55'),
(5, 'BRW-2026-005', 4, 6, '2026-02-11', '08:50:10', '2026-02-12', 'returned', NULL, '2026-02-11 01:50:10', '2026-02-11 01:50:10'),
(6, 'BRW-2026-006', 4, 6, '2026-02-19', '13:38:48', '2026-02-20', 'returned', NULL, '2026-02-19 06:38:48', '2026-02-19 06:38:48'),
(7, 'BRW-2026-007', 4, 6, '2026-02-22', '13:55:18', '2026-02-23', 'returned', NULL, '2026-02-22 06:55:18', '2026-02-22 06:55:18'),
(8, 'BRW-2026-008', 4, 6, '2026-02-23', '10:48:37', '2026-02-24', 'borrowed', NULL, '2026-02-23 03:48:37', '2026-02-23 03:48:37');

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('radio-inventory-monitoring-system-cache-bench:equipment:10:history:page:1:per:10:0', 'b:1;', 1770869029),
('radio-inventory-monitoring-system-cache-bench:equipment:10:history:page:1:per:10:1', 'b:1;', 1770869029),
('radio-inventory-monitoring-system-cache-bench:equipment:10:history:page:1:per:10:2', 'b:1;', 1770869029),
('radio-inventory-monitoring-system-cache-bench:equipment:10:history:page:1:per:10:3', 'b:1;', 1770869029),
('radio-inventory-monitoring-system-cache-bench:equipment:10:history:page:1:per:10:4', 'b:1;', 1770869029),
('radio-inventory-monitoring-system-cache-bench:equipment:10:history:page:1:per:10:5', 'b:1;', 1770869029),
('radio-inventory-monitoring-system-cache-bench:equipment:10:history:page:1:per:10:6', 'b:1;', 1770869029),
('radio-inventory-monitoring-system-cache-bench:equipment:10:history:page:1:per:10:7', 'b:1;', 1770869029),
('radio-inventory-monitoring-system-cache-bench:equipment:10:history:page:1:per:10:8', 'b:1;', 1770869029),
('radio-inventory-monitoring-system-cache-bench:equipment:10:history:page:1:per:10:9', 'b:1;', 1770869029),
('radio-inventory-monitoring-system-cache-bench:equipment:15:history:page:1:per:10:0', 'b:1;', 1770869026),
('radio-inventory-monitoring-system-cache-bench:equipment:15:history:page:1:per:10:1', 'b:1;', 1770869027),
('radio-inventory-monitoring-system-cache-bench:equipment:15:history:page:1:per:10:10', 'b:1;', 1770868991),
('radio-inventory-monitoring-system-cache-bench:equipment:15:history:page:1:per:10:11', 'b:1;', 1770868991),
('radio-inventory-monitoring-system-cache-bench:equipment:15:history:page:1:per:10:12', 'b:1;', 1770868991),
('radio-inventory-monitoring-system-cache-bench:equipment:15:history:page:1:per:10:13', 'b:1;', 1770868991),
('radio-inventory-monitoring-system-cache-bench:equipment:15:history:page:1:per:10:14', 'b:1;', 1770868991),
('radio-inventory-monitoring-system-cache-bench:equipment:15:history:page:1:per:10:2', 'b:1;', 1770869027),
('radio-inventory-monitoring-system-cache-bench:equipment:15:history:page:1:per:10:3', 'b:1;', 1770869027),
('radio-inventory-monitoring-system-cache-bench:equipment:15:history:page:1:per:10:4', 'b:1;', 1770869027),
('radio-inventory-monitoring-system-cache-bench:equipment:15:history:page:1:per:10:5', 'b:1;', 1770869027),
('radio-inventory-monitoring-system-cache-bench:equipment:15:history:page:1:per:10:6', 'b:1;', 1770869027),
('radio-inventory-monitoring-system-cache-bench:equipment:15:history:page:1:per:10:7', 'b:1;', 1770869027),
('radio-inventory-monitoring-system-cache-bench:equipment:15:history:page:1:per:10:8', 'b:1;', 1770869027),
('radio-inventory-monitoring-system-cache-bench:equipment:15:history:page:1:per:10:9', 'b:1;', 1770869027),
('radio-inventory-monitoring-system-cache-bench:equipment:3:history:page:1:per:10:0', 'b:1;', 1770869028),
('radio-inventory-monitoring-system-cache-bench:equipment:3:history:page:1:per:10:1', 'b:1;', 1770869028),
('radio-inventory-monitoring-system-cache-bench:equipment:3:history:page:1:per:10:2', 'b:1;', 1770869028),
('radio-inventory-monitoring-system-cache-bench:equipment:3:history:page:1:per:10:3', 'b:1;', 1770869028),
('radio-inventory-monitoring-system-cache-bench:equipment:3:history:page:1:per:10:4', 'b:1;', 1770869028),
('radio-inventory-monitoring-system-cache-bench:equipment:3:history:page:1:per:10:5', 'b:1;', 1770869028),
('radio-inventory-monitoring-system-cache-bench:equipment:3:history:page:1:per:10:6', 'b:1;', 1770869028),
('radio-inventory-monitoring-system-cache-bench:equipment:3:history:page:1:per:10:7', 'b:1;', 1770869028),
('radio-inventory-monitoring-system-cache-bench:equipment:3:history:page:1:per:10:8', 'b:1;', 1770869028),
('radio-inventory-monitoring-system-cache-bench:equipment:3:history:page:1:per:10:9', 'b:1;', 1770869028),
('radio-inventory-monitoring-system-cache-bench:equipment:9:history:page:1:per:10:0', 'b:1;', 1770869030),
('radio-inventory-monitoring-system-cache-bench:equipment:9:history:page:1:per:10:1', 'b:1;', 1770869030),
('radio-inventory-monitoring-system-cache-bench:equipment:9:history:page:1:per:10:2', 'b:1;', 1770869030),
('radio-inventory-monitoring-system-cache-bench:equipment:9:history:page:1:per:10:3', 'b:1;', 1770869030),
('radio-inventory-monitoring-system-cache-bench:equipment:9:history:page:1:per:10:4', 'b:1;', 1770869030),
('radio-inventory-monitoring-system-cache-bench:equipment:9:history:page:1:per:10:5', 'b:1;', 1770869030),
('radio-inventory-monitoring-system-cache-bench:equipment:9:history:page:1:per:10:6', 'b:1;', 1770869030),
('radio-inventory-monitoring-system-cache-bench:equipment:9:history:page:1:per:10:7', 'b:1;', 1770869030),
('radio-inventory-monitoring-system-cache-bench:equipment:9:history:page:1:per:10:8', 'b:1;', 1770869030),
('radio-inventory-monitoring-system-cache-bench:equipment:9:history:page:1:per:10:9', 'b:1;', 1770869030);

-- --------------------------------------------------------

--
-- Struktur dari tabel `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `equipment`
--

CREATE TABLE `equipment` (
  `id` bigint UNSIGNED NOT NULL,
  `code` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type_id` bigint UNSIGNED NOT NULL,
  `status_id` bigint UNSIGNED NOT NULL,
  `serial_number` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `purchase_date` date DEFAULT NULL,
  `warranty_end` date DEFAULT NULL,
  `location` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `condition_notes` text COLLATE utf8mb4_unicode_ci,
  `image_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image_uploaded_by` bigint UNSIGNED DEFAULT NULL,
  `image_uploaded_at` timestamp NULL DEFAULT NULL,
  `image_deleted_by` bigint UNSIGNED DEFAULT NULL,
  `image_deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `equipment`
--

INSERT INTO `equipment` (`id`, `code`, `name`, `type_id`, `status_id`, `serial_number`, `purchase_date`, `warranty_end`, `location`, `description`, `condition_notes`, `image_path`, `image_uploaded_by`, `image_uploaded_at`, `image_deleted_by`, `image_deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'HT-001', 'Motorola GP338', 1, 1, 'SN-HT-001', '2024-01-15', '2026-01-15', 'Gudang A', 'Handy Talky kondisi baik', NULL, 'equipment-images/k0oFFhtqW9mIQy5z1RjQVh0MJGKeP0Ieixyez2fK.jpg', 5, '2026-02-12 02:19:36', NULL, NULL, '2026-01-27 03:24:18', '2026-02-12 02:19:36'),
(2, 'HT-002', 'Motorola GP328', 1, 1, 'SN-HT-002', '2024-02-10', '2026-02-10', 'Gudang A', 'Handy Talky kondisi baik', NULL, 'equipment-images/Q43fq8m1E7Tjw16APfB0YFSlKAYiA8lcxAsxMkwJ.jpg', 2, '2026-02-12 03:36:53', NULL, NULL, '2026-01-27 03:24:18', '2026-02-12 03:36:53'),
(3, 'HT-003', 'Icom IC-V80', 1, 1, 'SN-HT-003', '2024-03-20', '2026-03-20', 'Gudang A', 'Handy Talky kondisi baik', NULL, 'equipment-images/HPh8D8U8vrsErMunZVLaPANiWHMZVyVnFzSUA3w2.jpg', 5, '2026-02-12 07:13:42', NULL, NULL, '2026-01-27 03:24:18', '2026-02-12 07:13:42'),
(4, 'HT-004', 'Yaesu VX-6R', 1, 1, 'SN-HT-004', '2024-04-05', '2026-04-05', 'Gudang A', 'Handy Talky waterproof', NULL, 'equipment-images/Y9x7iWr0gr3gaT0Kor5vmIIW8WPlMKzCa9uzKURc.jpg', 2, '2026-02-12 07:29:01', NULL, NULL, '2026-01-27 03:24:18', '2026-02-22 06:55:19'),
(5, 'BAT-001', 'Battery Pack 2000mAh', 2, 2, 'SN-BAT-001', '2024-05-10', '2025-05-10', 'Gudang B', 'Baterai untuk HT Motorola', NULL, 'equipment-images/W9pivnrhbO3dE3pLZUsI3pNaZtSNOGJqWBMYGXw9.jpg', 2, '2026-02-12 07:27:02', NULL, NULL, '2026-01-27 03:24:18', '2026-02-23 03:48:37'),
(6, 'BAT-002', 'Battery Pack 2000mAh', 2, 2, 'SN-BAT-002', '2024-05-10', '2025-05-10', 'Gudang B', 'Baterai untuk HT Motorola', NULL, 'equipment-images/wd65nmRXgxT8vvjA6vfxb8MEkj6FBNikXE6PyAYp.jpg', 2, '2026-02-12 07:27:21', NULL, NULL, '2026-01-27 03:24:18', '2026-02-23 03:48:37'),
(7, 'BAT-003', 'Battery Pack 2000mAh', 2, 1, 'SN-BAT-003', '2024-05-10', '2025-05-10', 'Gudang B', 'Baterai untuk HT Motorola', NULL, 'equipment-images/55DEIcLK2GMe7xPwsEmA9fEDA7BR4JgBmtg4zMrO.jpg', 2, '2026-02-12 07:27:34', NULL, NULL, '2026-01-27 03:24:18', '2026-02-22 06:55:19'),
(8, 'BAT-004', 'Battery Pack 2000mAh', 2, 1, 'SN-BAT-004', '2024-05-10', '2025-05-10', 'Gudang B', 'Baterai untuk HT Motorola', NULL, 'equipment-images/lyxet2EX6o5Ov8tIbvYfxReNuFHGT87OQx3ipOa8.jpg', 2, '2026-02-12 07:27:55', NULL, NULL, '2026-01-27 03:24:18', '2026-02-22 06:55:19'),
(9, 'BAT-005', 'Battery Pack 1800mAh', 2, 3, 'SN-BAT-005', '2024-06-01', '2025-06-01', 'Gudang B', 'Baterai untuk HT Icom', NULL, 'equipment-images/YhKe4L8Khtk7Uh6KnMYelBoARoUrmBbZCyDTR8cp.jpg', 2, '2026-02-12 07:24:00', NULL, NULL, '2026-01-27 03:24:19', '2026-02-12 07:24:00'),
(10, 'BAT-006', 'Battery Pack 1800mAh', 2, 1, 'SN-BAT-006', '2024-06-01', '2025-06-01', 'Gudang B', 'Baterai untuk HT Icom', NULL, 'equipment-images/r3pRmGBB1cnRcQ0FP1ulvxZ06xV3VcdnxsVGwCma.jpg', 2, '2026-02-12 07:24:21', NULL, NULL, '2026-01-27 03:24:19', '2026-02-12 07:24:21'),
(11, 'BAT-007', 'Battery Pack 2200mAh', 2, 1, 'SN-BAT-007', '2024-06-15', '2025-06-15', 'Gudang B', 'Baterai untuk HT Yaesu', NULL, 'equipment-images/HmYlRwsL87JPYWE5UK0KACPF46n28ldhukUXThgD.jpg', 2, '2026-02-12 07:24:34', NULL, NULL, '2026-01-27 03:24:19', '2026-02-12 07:24:34'),
(12, 'BAT-008', 'Battery Pack 2200mAh', 2, 1, 'SN-BAT-008', '2024-06-15', '2025-06-15', 'Gudang B', 'Baterai untuk HT Yaesu', NULL, 'equipment-images/hjJiuRuVU21Jny5mfaO0uaiVSrKCHofSjoitodJy.jpg', 2, '2026-02-12 07:25:45', NULL, NULL, '2026-01-27 03:24:19', '2026-02-12 07:25:45'),
(13, 'TAB-001', 'Samsung Galaxy Tab A8', 3, 2, 'SN-TAB-001', '2024-07-01', '2026-07-01', 'Kantor', 'Tablet untuk monitoring lapangan', NULL, 'equipment-images/PH8uef8DTWypznwyPcwnEbztzeacvE2WpgpmdiQu.jpg', 2, '2026-02-12 07:30:01', NULL, NULL, '2026-01-27 03:24:19', '2026-02-23 03:48:37'),
(14, 'TAB-002', 'Samsung Galaxy Tab A8', 3, 1, 'SN-TAB-002', '2024-07-01', '2026-07-01', 'Kantor', 'Tablet untuk monitoring lapangan', NULL, 'equipment-images/lCDSwSQWqe5Csq02KGWmXrkPdrVL22dbcrUa6WTq.jpg', 2, '2026-02-12 07:30:16', NULL, NULL, '2026-01-27 03:24:19', '2026-02-22 06:55:19'),
(15, 'TAB-003', 'Lenovo Tab M10', 3, 4, 'SN-TAB-003', '2024-08-10', '2026-08-10', 'Kantor', 'Tablet untuk dokumentasi', NULL, 'equipment-images/w0rpY863V6u3PUuqnhvbgmTy5YYLBfVXswS3QdSD.png', 2, '2026-02-12 07:22:24', 2, '2026-02-12 07:22:11', '2026-01-27 03:24:19', '2026-02-12 07:22:24'),
(16, 'TAB-004', 'Lenovo Tab M10', 3, 1, 'SN-TAB-004', '2024-08-10', '2026-08-10', 'Kantor', 'Tablet untuk dokumentasi', NULL, 'equipment-images/FmCSUrVtRMfAYoJZaSni0ZRmKLS6gpxbtEb0qG02.png', 2, '2026-02-12 07:23:08', NULL, NULL, '2026-01-27 03:24:19', '2026-02-12 07:23:08'),
(17, 'HT-010', 'Motorola GP338', 1, 2, NULL, NULL, NULL, NULL, 'Handy Talky digunakan untuk operasional.', NULL, 'equipment-images/HDZdjXmjZappRQOc1d8gcFxgCHjt2DIdip9nHSeO.jpg', 5, '2026-02-12 07:11:53', NULL, NULL, '2026-02-12 02:28:10', '2026-02-23 03:48:37');

-- --------------------------------------------------------

--
-- Struktur dari tabel `equipment_statuses`
--

CREATE TABLE `equipment_statuses` (
  `id` bigint UNSIGNED NOT NULL,
  `status_name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `equipment_statuses`
--

INSERT INTO `equipment_statuses` (`id`, `status_name`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Available', 'Equipment is available for borrowing', '2026-01-27 03:24:16', '2026-01-27 03:24:16'),
(2, 'Borrowed', 'Equipment is currently borrowed', '2026-01-27 03:24:16', '2026-01-27 03:24:16'),
(3, 'Damaged', 'Equipment is damaged', '2026-01-27 03:24:16', '2026-01-27 03:24:16'),
(4, 'Lost', 'Equipment is lost', '2026-01-27 03:24:16', '2026-01-27 03:24:16'),
(5, 'Maintenance', 'Equipment is under maintenance', '2026-01-27 03:24:16', '2026-01-27 03:24:16');

-- --------------------------------------------------------

--
-- Struktur dari tabel `equipment_types`
--

CREATE TABLE `equipment_types` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `equipment_types`
--

INSERT INTO `equipment_types` (`id`, `name`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Handy Talky', 'Portable radio communication device', '2026-01-27 03:24:16', '2026-01-27 03:24:16'),
(2, 'Baterai', 'Battery pack untuk radio', '2026-01-27 03:24:16', '2026-01-27 03:24:16'),
(3, 'Tablet', 'Tablet untuk monitoring', '2026-01-27 03:24:16', '2026-01-27 03:24:16');

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_01_19_022751_create_personal_access_tokens_table', 1),
(5, '2026_01_22_111647_add_columns_to_users_table', 1),
(6, '2026_01_22_111706_create_roles_table', 1),
(7, '2026_01_22_111713_create_equipment_statuses_table', 1),
(8, '2026_01_22_111713_create_equipment_table', 1),
(9, '2026_01_22_111713_create_equipment_types_table', 1),
(10, '2026_01_22_111842_add_foreign_keys_to_tables', 1),
(11, '2026_01_23_152607_create_borrowing_transactions_table', 1),
(12, '2026_01_23_152618_create_borrowing_details_table', 1),
(13, '2026_01_26_120000_update_roles_table', 1),
(14, '2026_01_27_000001_create_password_resets_table', 1),
(15, '2026_01_28_000000_create_audit_logs_table', 2),
(16, '2026_01_29_000000_add_image_fields_to_equipment_table', 2),
(17, '2026_01_30_000000_add_image_deleted_fields_to_equipment_table', 3),
(18, '2026_01_30_000001_rename_audit_log_table', 3),
(19, '2026_01_30_000002_add_damage_photo_to_return_details_table', 4),
(20, '2026_01_30_000003_create_return_tables_if_missing', 4),
(21, '2026_02_02_094928_add_qr_code_to_users_table', 5),
(22, '2026_02_02_094937_remove_qr_code_from_equipment_table', 5),
(23, '2026_02_02_120000_add_profile_photo_to_users_table', 6),
(24, '2026_02_04_120000_add_lost_form_to_return_details_table', 7),
(25, '2026_02_10_000000_add_time_columns_to_transactions', 8),
(26, '2026_02_10_000001_backfill_time_columns', 9),
(27, '2026_02_12_000100_add_history_lookup_indexes', 10),
(28, '2026_02_23_000001_add_qr_refreshed_at_to_users_table', 11);

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_resets`
--

CREATE TABLE `password_resets` (
  `id` bigint UNSIGNED NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(6) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expires_at` timestamp NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `personal_access_tokens`
--

INSERT INTO `personal_access_tokens` (`id`, `tokenable_type`, `tokenable_id`, `name`, `token`, `abilities`, `last_used_at`, `expires_at`, `created_at`, `updated_at`) VALUES
(1, 'App\\Models\\User', 1, 'auth-token', 'f52dfde81899bfd27d36d075449498fabe1515090e39b32488c7d1c566306eb0', '[\"*\"]', NULL, NULL, '2026-01-27 04:19:39', '2026-01-27 04:19:39'),
(2, 'App\\Models\\User', 2, 'auth-token', '7af43cde7bb978aa0148693affc4cdb556df2ba935716e6634d337dd84c0f24e', '[\"*\"]', NULL, NULL, '2026-01-27 04:21:38', '2026-01-27 04:21:38'),
(3, 'App\\Models\\User', 1, 'auth-token', '1a9ebfd19f61841ccc6db2dfbb153c8896c290038009d228d2245c381489f453', '[\"*\"]', NULL, NULL, '2026-01-27 04:46:13', '2026-01-27 04:46:13'),
(4, 'App\\Models\\User', 1, 'auth-token', 'c71f0bad86597cf19189d471e17befe30ffa36769e6ba29c6a3fe01feaad1b83', '[\"*\"]', NULL, NULL, '2026-01-28 02:01:11', '2026-01-28 02:01:11'),
(5, 'App\\Models\\User', 1, 'auth-token', 'cced2197ae3abf0eb3ef43bc3ae8e82c4cddea60d334a62bd23be5f2b155ff06', '[\"*\"]', NULL, NULL, '2026-01-28 02:50:47', '2026-01-28 02:50:47'),
(6, 'App\\Models\\User', 1, 'auth-token', '0022ed5084b33759fbee6d30000f38fb710fcd20b96626d784b467a73f74db5a', '[\"*\"]', NULL, NULL, '2026-01-28 03:01:52', '2026-01-28 03:01:52'),
(7, 'App\\Models\\User', 5, 'auth-token', '684bf854d9e508099eb990337f0b8d1117e5b46c201c29f01270473c901af570', '[\"*\"]', NULL, NULL, '2026-01-28 03:14:51', '2026-01-28 03:14:51'),
(8, 'App\\Models\\User', 5, 'auth-token', '4bb57c4d7c1b0220a8d00108636a1ddf189cb782d1a351cbfa9e4af1c35a6984', '[\"*\"]', NULL, NULL, '2026-01-28 03:15:30', '2026-01-28 03:15:30'),
(9, 'App\\Models\\User', 5, 'auth-token', '2781e949c58a8c305f0b436d78af83b4deed43b86046432d53cf0ea4887d8d6b', '[\"*\"]', NULL, NULL, '2026-01-28 03:32:07', '2026-01-28 03:32:07'),
(10, 'App\\Models\\User', 5, 'auth-token', 'f0cea2e3b1091c7007fda111f4a21d3bb8a2306235cb2962210134a782766758', '[\"*\"]', NULL, NULL, '2026-01-28 03:33:07', '2026-01-28 03:33:07'),
(11, 'App\\Models\\User', 5, 'auth-token', '2faa371052a04eb77b6b1e1b2440e07e60c46e698cba7b1639795b1d8b43dd27', '[\"*\"]', NULL, NULL, '2026-01-28 03:39:51', '2026-01-28 03:39:51'),
(12, 'App\\Models\\User', 5, 'auth-token', '313c7d4296665a21be749fd9c7a4cd83c48ebab7269397ffdaac7b6c03af7c84', '[\"*\"]', NULL, NULL, '2026-01-28 06:43:43', '2026-01-28 06:43:43'),
(13, 'App\\Models\\User', 5, 'auth-token', '8cecd67e19bb8b9cad8aa79e40222b3225670d27f107d7158d5f026a7696271e', '[\"*\"]', NULL, NULL, '2026-01-28 06:48:36', '2026-01-28 06:48:36'),
(14, 'App\\Models\\User', 4, 'auth-token', 'cab1f69d3e09f5ca00612a255cd32985352d096ba01bf34ba837c304426f92ca', '[\"*\"]', NULL, NULL, '2026-01-28 07:25:22', '2026-01-28 07:25:22'),
(15, 'App\\Models\\User', 5, 'auth-token', '07e403ad5e7dc41f129ccb59cd59f9649b884be1829d4af8db8632868d6eb74c', '[\"*\"]', NULL, NULL, '2026-01-28 07:27:06', '2026-01-28 07:27:06'),
(16, 'App\\Models\\User', 6, 'auth-token', '4a7649b8e443b569ad4f608288f07eb62fa94dd17403e7fdcaff778f00f26282', '[\"*\"]', NULL, NULL, '2026-01-28 08:05:52', '2026-01-28 08:05:52'),
(17, 'App\\Models\\User', 2, 'auth-token', 'a0e4176638aabee0ebd3d9576c3facbe80ad8691edbec0caa818ff40310fd015', '[\"*\"]', NULL, NULL, '2026-01-28 08:13:09', '2026-01-28 08:13:09'),
(18, 'App\\Models\\User', 4, 'auth-token', '7e6a281b7a798f9f0b0b9f44a6f68ccaf09ed88a423e52f92ec487951494d65f', '[\"*\"]', NULL, NULL, '2026-01-29 02:44:34', '2026-01-29 02:44:34'),
(19, 'App\\Models\\User', 2, 'auth-token', '0c246a40456da56aedd3d223969acb14253dd9341ced285972e90cbe7805ca2f', '[\"*\"]', NULL, NULL, '2026-01-29 06:41:47', '2026-01-29 06:41:47'),
(20, 'App\\Models\\User', 5, 'auth-token', '5304fecc44288105775f2c31924d8d7074052e69f7cc53f344e8d6ad9d8d1d0c', '[\"*\"]', NULL, NULL, '2026-01-29 06:47:05', '2026-01-29 06:47:05'),
(21, 'App\\Models\\User', 2, 'auth-token', '7cf1ee98320f3e0e31f4ba30e7aa7a3f613237a83353c76427dc2619653550ea', '[\"*\"]', NULL, NULL, '2026-01-29 06:51:56', '2026-01-29 06:51:56'),
(22, 'App\\Models\\User', 2, 'auth-token', '9edf5420fdf7202bb6811f2c65901794c1cd0ae7e10c9baacc0e4fcc4881266f', '[\"*\"]', NULL, NULL, '2026-01-29 07:54:22', '2026-01-29 07:54:22'),
(23, 'App\\Models\\User', 2, 'auth-token', 'f46e211d19dd3c96b819d27221defd5cc0560a32ced2d96eea73247840ef1f42', '[\"*\"]', NULL, NULL, '2026-01-30 02:17:16', '2026-01-30 02:17:16'),
(24, 'App\\Models\\User', 5, 'auth-token', 'ca83dbe258bda121a36680546a851d135131ec7d793034e8964e2447fc82837d', '[\"*\"]', NULL, NULL, '2026-01-30 03:22:38', '2026-01-30 03:22:38'),
(25, 'App\\Models\\User', 2, 'auth-token', '8078b84bc30369071497536fb1f5adfcd2a0a98674e081a2ae79c82c3108febc', '[\"*\"]', NULL, NULL, '2026-01-30 06:24:18', '2026-01-30 06:24:18'),
(26, 'App\\Models\\User', 2, 'auth-token', 'ff264b120a2176f22164cfbd4c5778620ae5f233d1cdad3dcef705a5fd68a50f', '[\"*\"]', NULL, NULL, '2026-01-30 07:15:19', '2026-01-30 07:15:19'),
(27, 'App\\Models\\User', 2, 'auth-token', '500807a5b60b38aee4720b26793716792b82b7aa9681ed362ac80f66321f85ee', '[\"*\"]', NULL, NULL, '2026-02-02 01:47:18', '2026-02-02 01:47:18'),
(28, 'App\\Models\\User', 4, 'auth-token', '559e219886f47cf4da206ffc8cee4ab47840ad85f0baf8ef667777dd949a0f51', '[\"*\"]', NULL, NULL, '2026-02-02 02:32:34', '2026-02-02 02:32:34'),
(29, 'App\\Models\\User', 5, 'auth-token', '7c6a1d92af088073779e3adfacd394e560762902007b8754bb4237fbc85946c3', '[\"*\"]', NULL, NULL, '2026-02-02 04:44:29', '2026-02-02 04:44:29'),
(30, 'App\\Models\\User', 5, 'auth-token', 'bfe4fa2786fdcf21ee425eea1a74dcdcbc5092f6d7ea21dbba676035258254cd', '[\"*\"]', NULL, NULL, '2026-02-02 07:19:59', '2026-02-02 07:19:59'),
(31, 'App\\Models\\User', 2, 'auth-token', '79b3f81c4f3e33a0f88fecba21b668cd39ea5de18d45074ad8bb91912a7c878c', '[\"*\"]', NULL, NULL, '2026-02-02 09:06:05', '2026-02-02 09:06:05'),
(32, 'App\\Models\\User', 4, 'auth-token', '5c288f7d1ce695741f9fd8773fa7c4c99b775f286747ec1699a5e4670d7adc8a', '[\"*\"]', NULL, NULL, '2026-02-03 01:55:15', '2026-02-03 01:55:15'),
(33, 'App\\Models\\User', 6, 'auth-token', '57f4eed90da80492573d549715b69185a5031b4bfe4014a96bdaee15c42e3fec', '[\"*\"]', NULL, NULL, '2026-02-03 03:45:28', '2026-02-03 03:45:28'),
(34, 'App\\Models\\User', 6, 'auth-token', 'd15fc75ff8c958c7be1451c18ac275d8acd2c6d1646e74d1017f9511b4f8b0fd', '[\"*\"]', NULL, NULL, '2026-02-04 01:19:41', '2026-02-04 01:19:41'),
(35, 'App\\Models\\User', 5, 'auth-token', 'c7ed983bfef78d805c5de0fa131b47ffba89f87537f81d71fa7e4bc2bef7ca71', '[\"*\"]', NULL, NULL, '2026-02-04 01:23:50', '2026-02-04 01:23:50'),
(36, 'App\\Models\\User', 6, 'auth-token', 'c4a5cf52634f8e21954bb438ce4fbcf907c1a3f8dc75fc4fb80f0a5543527cf0', '[\"*\"]', NULL, NULL, '2026-02-04 01:32:32', '2026-02-04 01:32:32'),
(37, 'App\\Models\\User', 5, 'auth-token', 'ffa86be2a7a40be933c126373ab68058616f867b4ff0be49d1a775d7ddac3756', '[\"*\"]', NULL, NULL, '2026-02-04 02:21:54', '2026-02-04 02:21:54'),
(38, 'App\\Models\\User', 6, 'auth-token', 'a7340090d205d28490804cc9666079d8a9e6029e278add2652283a1e386d5797', '[\"*\"]', NULL, NULL, '2026-02-04 02:31:15', '2026-02-04 02:31:15'),
(39, 'App\\Models\\User', 4, 'auth-token', '9c27fca81b9352cf15f1fb860d80649add8d25b3b255c1cd3ced1cdef2350e9c', '[\"*\"]', NULL, NULL, '2026-02-04 06:13:55', '2026-02-04 06:13:55'),
(40, 'App\\Models\\User', 6, 'auth-token', '095320a3ad389996e8ec00c4a8d02d4f9597b5139bcc8dc04926580f672630c1', '[\"*\"]', NULL, NULL, '2026-02-04 06:14:51', '2026-02-04 06:14:51'),
(41, 'App\\Models\\User', 5, 'auth-token', '1b666fd94ad2aa9220a52ed0721ffcccd3e678445f50285548bcc17013a7bc8a', '[\"*\"]', NULL, NULL, '2026-02-08 01:18:15', '2026-02-08 01:18:15'),
(42, 'App\\Models\\User', 6, 'auth-token', '4c9b2ebb7768092dd784c4009df0c128bdb814219508263775903d056b3ab441', '[\"*\"]', NULL, NULL, '2026-02-08 01:19:58', '2026-02-08 01:19:58'),
(43, 'App\\Models\\User', 6, 'auth-token', '3219b5799249151d9bf960e373d37cd24ac51ad31aee91d7dff78e5b8385c9d8', '[\"*\"]', NULL, NULL, '2026-02-09 03:04:05', '2026-02-09 03:04:05'),
(44, 'App\\Models\\User', 6, 'auth-token', 'ad5b4240857146c9e2eae84cc5b7a4ae1d3262256c72e0201f3c468538826867', '[\"*\"]', NULL, NULL, '2026-02-09 03:12:20', '2026-02-09 03:12:20'),
(45, 'App\\Models\\User', 6, 'auth-token', '666219fb0e84ea83222f0e51fac1f001e83f3acb0c0d77239777426a02f2e97e', '[\"*\"]', NULL, NULL, '2026-02-09 07:38:38', '2026-02-09 07:38:38'),
(46, 'App\\Models\\User', 5, 'auth-token', 'a7e7326e757862e8de8b86e630b448039dc3550f7886732230ccf34d778a2534', '[\"*\"]', NULL, NULL, '2026-02-10 01:29:40', '2026-02-10 01:29:40'),
(47, 'App\\Models\\User', 6, 'auth-token', '98096056f91d7f0d3274d0ae5c7509455e4da562bd56b64af00dc9096fd34a54', '[\"*\"]', NULL, NULL, '2026-02-10 02:22:11', '2026-02-10 02:22:11'),
(48, 'App\\Models\\User', 6, 'auth-token', 'fa9fdc3402049e719712571b1e12a39d79ab3c11c07396b70a18ef294d9c3041', '[\"*\"]', NULL, NULL, '2026-02-11 01:38:14', '2026-02-11 01:38:14'),
(49, 'App\\Models\\User', 5, 'auth-token', '444fe43b09fc8bef4b143929964c2effb44556a26c95994ef190b66be4508c5f', '[\"*\"]', NULL, NULL, '2026-02-11 03:04:40', '2026-02-11 03:04:40'),
(50, 'App\\Models\\User', 5, 'auth-token', 'ec84961e0a5f13493a58427678c943681a8e93c0328380ebb7d5fa62e772d27b', '[\"*\"]', NULL, NULL, '2026-02-11 04:24:24', '2026-02-11 04:24:24'),
(51, 'App\\Models\\User', 2, 'auth-token', 'c93bac87457a2e423be578b8539c2e30310d9c5a49fbe4478de81fc9c38629f1', '[\"*\"]', NULL, NULL, '2026-02-11 08:15:25', '2026-02-11 08:15:25'),
(52, 'App\\Models\\User', 5, 'auth-token', '277c59776f374d47da922bdc6d0725f9be4d1479a0280dedb1f464ce8d2ad5a7', '[\"*\"]', NULL, NULL, '2026-02-12 02:15:53', '2026-02-12 02:15:53'),
(53, 'App\\Models\\User', 2, 'auth-token', '4bfb24c90f300f89f72819e1dbd3476b9559ee95f5cddd01d474faee869f3acd', '[\"*\"]', NULL, NULL, '2026-02-12 03:12:57', '2026-02-12 03:12:57'),
(54, 'App\\Models\\User', 4, 'auth-token', 'fb7f95a5fd24f072080a6ae473cc1a43723a3359ded3948bdbcec969243f05a8', '[\"*\"]', NULL, NULL, '2026-02-12 03:15:42', '2026-02-12 03:15:42'),
(55, 'App\\Models\\User', 6, 'auth-token', '0be4abdebbf039a79a3eedebf0699f51a4c0de4ad4dd1fb364f45691bc01e932', '[\"*\"]', NULL, NULL, '2026-02-12 03:16:52', '2026-02-12 03:16:52'),
(56, 'App\\Models\\User', 2, 'auth-token', 'be03e1c96d95177ef6c0cabe5fb523f9363fadb5638588b716febd65daa998d6', '[\"*\"]', NULL, NULL, '2026-02-12 03:33:11', '2026-02-12 03:33:11'),
(57, 'App\\Models\\User', 2, 'auth-token', 'bee2371e50acce9237972959923e31c0b34e9c919edb98d72421d1f4c8150e86', '[\"*\"]', NULL, NULL, '2026-02-12 06:52:45', '2026-02-12 06:52:45'),
(58, 'App\\Models\\User', 5, 'auth-token', '324e60de09fc4596e58c17e7fcda16d1f2ecd98cad347ca32305767b34c27248', '[\"*\"]', NULL, NULL, '2026-02-12 07:10:59', '2026-02-12 07:10:59'),
(59, 'App\\Models\\User', 2, 'auth-token', '55f37d2723a3c4015df6962d6340e85ff0af3e1f7a56487c53eee0308197649d', '[\"*\"]', NULL, NULL, '2026-02-12 07:18:57', '2026-02-12 07:18:57'),
(60, 'App\\Models\\User', 4, 'auth-token', '16bb340a54f43716074f67ff607290a07f979ff6d335b31f7789a8ed03b4387a', '[\"*\"]', NULL, NULL, '2026-02-12 07:52:57', '2026-02-12 07:52:57'),
(61, 'App\\Models\\User', 4, 'auth-token', '340ca210d32312e4695b8c3fe5fa19b1471c1aa464a72b4dffc174210bd7e851', '[\"*\"]', NULL, NULL, '2026-02-13 07:28:23', '2026-02-13 07:28:23'),
(62, 'App\\Models\\User', 5, 'auth-token', '904e687091a1038634cc6a50f0fa72d4d9a4dadc1a92acc9421caef372fd89ad', '[\"*\"]', NULL, NULL, '2026-02-16 04:24:42', '2026-02-16 04:24:42'),
(63, 'App\\Models\\User', 2, 'auth-token', 'f4d00f4170a8bb80918bc5eb28c3589d3a0fdeb9d02d1f29fd84d1e7e571e197', '[\"*\"]', NULL, NULL, '2026-02-16 04:57:59', '2026-02-16 04:57:59'),
(64, 'App\\Models\\User', 2, 'auth-token', '5b9b4127f2db86fa06120419215e164be9b03af38537de8d37c6a0f59ef22bd6', '[\"*\"]', NULL, NULL, '2026-02-19 03:42:13', '2026-02-19 03:42:13'),
(65, 'App\\Models\\User', 5, 'auth-token', 'fd1c39c482dfc1a4a8ad929ea4690318145a0329c6ea8f076f7211f3aef2bf6b', '[\"*\"]', NULL, NULL, '2026-02-19 03:58:01', '2026-02-19 03:58:01'),
(66, 'App\\Models\\User', 6, 'auth-token', '984cbd4ddbe6ba96a449fe5830f6309520d174fac0eace6e26b890317d41a6bb', '[\"*\"]', NULL, NULL, '2026-02-19 03:58:50', '2026-02-19 03:58:50'),
(67, 'App\\Models\\User', 4, 'auth-token', '3695fea0eabec8babd012ecf373716773372b9aa19012d4963063495bd482186', '[\"*\"]', NULL, NULL, '2026-02-19 03:59:48', '2026-02-19 03:59:48'),
(68, 'App\\Models\\User', 5, 'auth-token', '7a1b5143bc660197e3bfb06ce774e9977be5e216b09bfac4fe7649431bfaa5d4', '[\"*\"]', NULL, NULL, '2026-02-19 04:00:56', '2026-02-19 04:00:56'),
(69, 'App\\Models\\User', 6, 'auth-token', '5ab9e9d01a3c18e554ba73a6451bde3416e647436a435c5c41379feb69ee1375', '[\"*\"]', NULL, NULL, '2026-02-19 06:30:56', '2026-02-19 06:30:56'),
(70, 'App\\Models\\User', 6, 'auth-token', 'fe3b7a076680dfc9ce801f9cdbbde9677b32de833d23d5ad5cf949b697c57f61', '[\"*\"]', NULL, NULL, '2026-02-19 06:33:25', '2026-02-19 06:33:25'),
(71, 'App\\Models\\User', 5, 'auth-token', '493e4c6dc99bb483498252803f89b293d91c39c5919ec603ce1faaff92deb77e', '[\"*\"]', NULL, NULL, '2026-02-19 07:51:56', '2026-02-19 07:51:56'),
(72, 'App\\Models\\User', 2, 'auth-token', '6dde9fa915c2556a081d8aac57b5f83ef848d754b02a67771cf71a6afa4a1809', '[\"*\"]', NULL, NULL, '2026-02-22 06:52:25', '2026-02-22 06:52:25'),
(73, 'App\\Models\\User', 6, 'auth-token', '15a387c77cc4a8ca9b23aebda25bae21d2b001340147f15ec40bb67f96270fac', '[\"*\"]', NULL, NULL, '2026-02-22 06:54:26', '2026-02-22 06:54:26'),
(74, 'App\\Models\\User', 6, 'auth-token', '98c742a7b4dc3d6ced473feb765b9c84ccc30ff56a277511cab5072fe8c406a2', '[\"*\"]', NULL, NULL, '2026-02-23 00:48:32', '2026-02-23 00:48:32'),
(75, 'App\\Models\\User', 4, 'auth-token', 'f02bfb2574c4d1d756a17cb8ebe8d18eb42439c7b0529e4e8a4f067a78dbd3d3', '[\"*\"]', NULL, NULL, '2026-02-23 00:48:44', '2026-02-23 00:48:44'),
(76, 'App\\Models\\User', 2, 'auth-token', '65cea4f4d2f7d3c4bc27cbe3b4dee952508ef1273ca5bf05b6adaff0a6001a1b', '[\"*\"]', NULL, NULL, '2026-02-23 01:00:28', '2026-02-23 01:00:28'),
(77, 'App\\Models\\User', 2, 'auth-token', '5183afb211aff5629ddb6b242fb0d64c195cf225bf844eb1345a27baf843b8ac', '[\"*\"]', NULL, NULL, '2026-02-23 01:38:24', '2026-02-23 01:38:24'),
(78, 'App\\Models\\User', 5, 'auth-token', '0d20e362aebf40edab8ff5cf16dd32cd009c0f8647b4bfe1f8ee657d139bdc3f', '[\"*\"]', NULL, NULL, '2026-02-23 01:44:22', '2026-02-23 01:44:22'),
(79, 'App\\Models\\User', 5, 'auth-token', '01a99ad5da0b4a6d32490d8f59c1fa5799a52026fc370f422392dfbea33967c1', '[\"*\"]', NULL, NULL, '2026-02-23 01:46:39', '2026-02-23 01:46:39'),
(80, 'App\\Models\\User', 5, 'auth-token', 'a4dd10b57bcbadc7bfa1f320011227327c01e8f0de6a52dd14d276a531649eae', '[\"*\"]', NULL, NULL, '2026-02-23 01:50:06', '2026-02-23 01:50:06'),
(81, 'App\\Models\\User', 6, 'auth-token', '6cf84efbb50f270c966c881f6dedddacd8d854c9ee2a1ed182664ce82e689aa7', '[\"*\"]', NULL, NULL, '2026-02-23 02:17:03', '2026-02-23 02:17:03'),
(82, 'App\\Models\\User', 6, 'auth-token', 'b317ee8d98d0957f43177ecb5008e4e98dad14ec737b2a9d44d60a776698b9c1', '[\"*\"]', NULL, NULL, '2026-02-23 03:30:15', '2026-02-23 03:30:15'),
(83, 'App\\Models\\User', 4, 'auth-token', '9f1cd7cada7813c44a603645869acf635dfbd54b90f4fb0f4bcb3f42eb39e81e', '[\"*\"]', NULL, NULL, '2026-02-23 03:34:11', '2026-02-23 03:34:11'),
(84, 'App\\Models\\User', 5, 'auth-token', 'e82e7a760a064d69dd0f2df9e0a9126513e04e3bd26754abf1a7705fde9d14ff', '[\"*\"]', NULL, NULL, '2026-02-23 07:00:27', '2026-02-23 07:00:27'),
(85, 'App\\Models\\User', 6, 'auth-token', '646bb2a58cc5d46b7b5e49bfc812c74358a8e2e50c733c7b9700bd504b9c0db1', '[\"*\"]', NULL, NULL, '2026-02-23 07:02:11', '2026-02-23 07:02:11'),
(86, 'App\\Models\\User', 2, 'auth-token', '592666801a9a9b5691e32257829780835198398704476662e424fb9b298b66f5', '[\"*\"]', NULL, NULL, '2026-02-23 07:07:37', '2026-02-23 07:07:37');

-- --------------------------------------------------------

--
-- Struktur dari tabel `return_details`
--

CREATE TABLE `return_details` (
  `id` bigint UNSIGNED NOT NULL,
  `return_transaction_id` bigint UNSIGNED NOT NULL,
  `equipment_id` bigint UNSIGNED NOT NULL,
  `returned_condition` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'good',
  `damage_description` text COLLATE utf8mb4_unicode_ci,
  `damage_photo_path` text COLLATE utf8mb4_unicode_ci,
  `lost_form_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_damaged` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `return_details`
--

INSERT INTO `return_details` (`id`, `return_transaction_id`, `equipment_id`, `returned_condition`, `damage_description`, `damage_photo_path`, `lost_form_path`, `is_damaged`, `created_at`) VALUES
(1, 1, 9, 'good', NULL, NULL, NULL, 0, '2026-02-09 08:04:00'),
(2, 1, 10, 'good', NULL, NULL, NULL, 0, '2026-02-09 08:04:00'),
(3, 1, 15, 'good', NULL, NULL, NULL, 0, '2026-02-09 08:04:00'),
(4, 1, 3, 'good', NULL, NULL, NULL, 0, '2026-02-09 08:04:01'),
(5, 2, 1, 'good', NULL, NULL, NULL, 0, '2026-02-10 06:01:54'),
(6, 2, 5, 'good', NULL, NULL, NULL, 0, '2026-02-10 06:01:54'),
(7, 2, 6, 'good', NULL, NULL, NULL, 0, '2026-02-10 06:01:54'),
(8, 2, 13, 'good', NULL, NULL, NULL, 0, '2026-02-10 06:01:54'),
(9, 3, 2, 'good', NULL, NULL, NULL, 0, '2026-02-10 06:27:11'),
(10, 3, 7, 'good', NULL, NULL, NULL, 0, '2026-02-10 06:27:11'),
(11, 3, 8, 'good', NULL, NULL, NULL, 0, '2026-02-10 06:27:12'),
(12, 3, 14, 'good', NULL, NULL, NULL, 0, '2026-02-10 06:27:12'),
(13, 4, 3, 'good', NULL, NULL, NULL, 0, '2026-02-11 01:46:25'),
(14, 4, 10, 'good', NULL, NULL, NULL, 0, '2026-02-11 01:46:25'),
(15, 4, 9, 'good', NULL, NULL, NULL, 0, '2026-02-11 01:46:26'),
(16, 4, 15, 'good', NULL, NULL, NULL, 0, '2026-02-11 01:46:26'),
(17, 5, 3, 'good', NULL, NULL, NULL, 0, '2026-02-11 01:52:49'),
(18, 5, 9, 'damaged', 'Baterai sudah tidak dapat digunakan.', '[\"return-damage-photos\\/QvKGkebVfXy4Is0tSCXqprocmrOyND6SexPol0TH.jpg\"]', NULL, 1, '2026-02-11 01:52:49'),
(19, 5, 10, 'good', NULL, NULL, NULL, 0, '2026-02-11 01:52:50'),
(20, 5, 15, 'lost', NULL, NULL, 'return-lost-forms/fDgg9VT0W3XIAYxFaXH7x7fgeAlHUicETehEiCy9.pdf', 0, '2026-02-11 01:52:50'),
(21, 6, 14, 'good', NULL, NULL, NULL, 0, '2026-02-19 07:49:24'),
(22, 6, 4, 'good', NULL, NULL, NULL, 0, '2026-02-19 07:49:24'),
(23, 6, 8, 'good', NULL, NULL, NULL, 0, '2026-02-19 07:49:24'),
(24, 6, 7, 'good', NULL, NULL, NULL, 0, '2026-02-19 07:49:24'),
(25, 7, 4, 'good', NULL, NULL, NULL, 0, '2026-02-23 06:14:56'),
(26, 7, 7, 'good', NULL, NULL, NULL, 0, '2026-02-23 06:14:56'),
(27, 7, 8, 'good', NULL, NULL, NULL, 0, '2026-02-23 06:14:56'),
(28, 7, 14, 'good', NULL, NULL, NULL, 0, '2026-02-23 06:14:56');

-- --------------------------------------------------------

--
-- Struktur dari tabel `return_transactions`
--

CREATE TABLE `return_transactions` (
  `id` bigint UNSIGNED NOT NULL,
  `transaction_code` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `borrowing_transaction_id` bigint UNSIGNED NOT NULL,
  `receiver_officer_id` bigint UNSIGNED NOT NULL,
  `return_date` date DEFAULT NULL,
  `return_time` time DEFAULT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'returned',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `return_transactions`
--

INSERT INTO `return_transactions` (`id`, `transaction_code`, `borrowing_transaction_id`, `receiver_officer_id`, `return_date`, `return_time`, `status`, `notes`, `created_at`, `updated_at`) VALUES
(1, 'RTN-20260209150400', 3, 6, '2026-02-09', NULL, 'completed', NULL, NULL, NULL),
(2, 'RTN-20260210130153', 1, 6, '2026-02-10', NULL, 'completed', NULL, NULL, NULL),
(3, 'RTN-20260210132711', 2, 6, '2026-02-10', NULL, 'completed', NULL, NULL, NULL),
(4, 'RTN-20260211084625', 4, 6, '2026-02-11', '08:46:25', 'completed', NULL, NULL, '2026-02-11 01:46:25'),
(5, 'RTN-20260211085249', 5, 6, '2026-02-11', '08:52:49', 'completed', NULL, NULL, '2026-02-11 01:52:49'),
(6, 'RTN-20260219144924', 6, 6, '2026-02-19', '14:49:24', 'completed', NULL, NULL, '2026-02-19 07:49:24'),
(7, 'RTN-20260223131456', 7, 6, '2026-02-23', '13:14:56', 'completed', NULL, NULL, '2026-02-23 06:14:56');

-- --------------------------------------------------------

--
-- Struktur dari tabel `roles`
--

CREATE TABLE `roles` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `roles`
--

INSERT INTO `roles` (`id`, `name`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'Mengelola data alat dan pengguna sistem', '2026-01-27 03:24:16', '2026-01-27 03:24:16'),
(2, 'Manager', 'Memantau inventaris dan membuat laporan', '2026-01-27 03:24:16', '2026-01-27 03:24:16'),
(3, 'Petugas', 'Melayani dan memverifikasi transaksi peminjaman alat', '2026-01-27 03:24:16', '2026-01-27 03:24:16'),
(4, 'Pekerja', 'Meminjam dan mengembalikan alat komunikasi', '2026-01-27 03:24:16', '2026-01-27 03:24:16');

-- --------------------------------------------------------

--
-- Struktur dari tabel `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `nik` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role_id` bigint UNSIGNED NOT NULL DEFAULT '4',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '0',
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `profile_photo_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `qr_code_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `qr_code_data` text COLLATE utf8mb4_unicode_ci,
  `qr_refreshed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `nik`, `name`, `email`, `role_id`, `email_verified_at`, `password`, `remember_token`, `is_active`, `phone`, `profile_photo_path`, `qr_code_path`, `qr_code_data`, `qr_refreshed_at`, `created_at`, `updated_at`) VALUES
(1, '1001', 'Joko Widodo', 'admin@radio.com', 1, NULL, '$2y$12$kANDG/27e/90YOosErgupOsuwB44Djzmj23kXVo9iSy5wGKWMBx/6', NULL, 1, '081234567801', NULL, 'qr_codes/users/qr_user_1_1001.png', 'USER-1-1001-Joko Widodo', NULL, '2026-01-27 03:24:17', '2026-02-02 02:52:21'),
(2, '332207000903610014', 'Cakrajiya Najmudin', 'manager@radio.com', 2, NULL, '$2y$12$HZ89kFtoejFIJiV32paD3OVKRtYeknPAXNPuRy4jN49084FYE0eC6', NULL, 1, '04684915928', NULL, 'qr_codes/users/qr_user_2_2001.png', 'USER-2-2001-Manager System', NULL, '2026-01-27 03:24:17', '2026-02-19 07:56:29'),
(3, '3001', 'Petugas System', 'petugas@radio.com', 3, NULL, '$2y$12$JOO4fP/0muX4U10/rde/GuNqaymx0QyYwPSWcitbCPwJOkcmIsjUu', NULL, 1, '081234567803', NULL, 'qr_codes/users/qr_user_3_3001.png', 'USER-3-3001-Petugas System', NULL, '2026-01-27 03:24:17', '2026-02-02 02:52:21'),
(4, '3322070009000046', 'Hafidz Nurul', 'pekerja@radio.com', 4, NULL, '$2y$12$bLmxKBivDdds7Bp2rYhJ4OrK8TdyP2SiydH8v34c8SkgG0zkhNsbi', NULL, 1, '081234567804', NULL, 'qr_codes/users/qr_user_4_4001.png', 'USER-4-4001-Pekerja System', NULL, '2026-01-27 03:24:18', '2026-02-19 07:55:00'),
(5, '3173020501060003', 'Ivan Admaja Kuncoro', 'ivank.admin@radio.com', 1, NULL, '$2y$12$N1f92zRwaCA50Mv93vIdyeFRptPZV2Ph8kW0e05oyzTMIWj4BSIZu', NULL, 1, '089619242472', 'profile-photos/WbMHhyfJwhxfEHEbKvIq3YBT3444J4O5cwc1Sv94.jpg', 'qr_codes/users/qr_user_5_3173020501060003.png', 'USER-5-3173020501060003-Ivan Admaja Kuncoro', NULL, '2026-01-28 02:48:59', '2026-02-02 04:50:06'),
(6, '3173020501060004', 'Muhammad Royyan', 'royyan.petugas@radio.com', 3, NULL, '$2y$12$pHKPqQyXyVkcVz5M/ipE..BOOzfnG1ddqvd2LfyxEECiHx82W2sg6', NULL, 1, '0821-2482-3370', 'profile-photos/iCquha5tqoHVumNrl6EroNMtVHQEwu69880m5rQD.jpg', 'qr_codes/users/qr_user_6_3173020501060004.png', 'USER-6-3173020501060004-Muhammad Royyan', NULL, '2026-01-28 06:42:43', '2026-02-03 03:46:01');

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `vw_active_borrowings`
-- (Lihat di bawah untuk tampilan aktual)
--
CREATE TABLE `vw_active_borrowings` (
`transaction_code` varchar(50)
,`borrower_name` varchar(255)
,`nik` varchar(20)
,`officer_name` varchar(255)
,`borrow_date` date
,`total_items` bigint
,`equipment_codes` text
);

-- --------------------------------------------------------

--
-- Stand-in struktur untuk tampilan `vw_equipment_usage_history`
-- (Lihat di bawah untuk tampilan aktual)
--
CREATE TABLE `vw_equipment_usage_history` (
`equipment_code` varchar(50)
,`equipment_name` varchar(255)
,`equipment_type` varchar(100)
,`borrower_name` varchar(255)
,`borrow_date` date
,`return_date` date
,`usage_hours` bigint
,`returned_condition` varchar(50)
);

--
-- Indeks untuk tabel yang dibuang
--

--
-- Indeks untuk tabel `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `audit_log_user_id_foreign` (`user_id`);

--
-- Indeks untuk tabel `borrowing_details`
--
ALTER TABLE `borrowing_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `borrowing_details_transaction_id_foreign` (`transaction_id`),
  ADD KEY `bd_equipment_transaction_idx` (`equipment_id`,`transaction_id`);

--
-- Indeks untuk tabel `borrowing_transactions`
--
ALTER TABLE `borrowing_transactions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `borrowing_transactions_transaction_code_unique` (`transaction_code`),
  ADD KEY `borrowing_transactions_officer_id_foreign` (`officer_id`),
  ADD KEY `bt_borrow_date_id_idx` (`borrow_date`,`id`),
  ADD KEY `bt_borrower_borrow_date_idx` (`borrower_id`,`borrow_date`);

--
-- Indeks untuk tabel `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indeks untuk tabel `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indeks untuk tabel `equipment`
--
ALTER TABLE `equipment`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `equipment_code_unique` (`code`),
  ADD KEY `equipment_type_id_foreign` (`type_id`),
  ADD KEY `equipment_status_id_foreign` (`status_id`),
  ADD KEY `equipment_image_uploaded_by_foreign` (`image_uploaded_by`),
  ADD KEY `equipment_image_deleted_by_foreign` (`image_deleted_by`);

--
-- Indeks untuk tabel `equipment_statuses`
--
ALTER TABLE `equipment_statuses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `equipment_statuses_status_name_unique` (`status_name`);

--
-- Indeks untuk tabel `equipment_types`
--
ALTER TABLE `equipment_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `equipment_types_name_unique` (`name`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indeks untuk tabel `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indeks untuk tabel `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indeks untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  ADD KEY `personal_access_tokens_expires_at_index` (`expires_at`);

--
-- Indeks untuk tabel `return_details`
--
ALTER TABLE `return_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `rd_return_equipment_idx` (`return_transaction_id`,`equipment_id`),
  ADD KEY `rd_equipment_created_idx` (`equipment_id`,`created_at`);

--
-- Indeks untuk tabel `return_transactions`
--
ALTER TABLE `return_transactions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `return_transactions_transaction_code_unique` (`transaction_code`),
  ADD KEY `return_transactions_receiver_officer_id_foreign` (`receiver_officer_id`),
  ADD KEY `rt_borrowing_return_date_idx` (`borrowing_transaction_id`,`return_date`);

--
-- Indeks untuk tabel `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_unique` (`name`);

--
-- Indeks untuk tabel `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_nik_unique` (`nik`),
  ADD KEY `users_role_id_foreign` (`role_id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT untuk tabel `borrowing_details`
--
ALTER TABLE `borrowing_details`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT untuk tabel `borrowing_transactions`
--
ALTER TABLE `borrowing_transactions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `equipment`
--
ALTER TABLE `equipment`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT untuk tabel `equipment_statuses`
--
ALTER TABLE `equipment_statuses`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `equipment_types`
--
ALTER TABLE `equipment_types`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT untuk tabel `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=87;

--
-- AUTO_INCREMENT untuk tabel `return_details`
--
ALTER TABLE `return_details`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT untuk tabel `return_transactions`
--
ALTER TABLE `return_transactions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

-- --------------------------------------------------------

--
-- Struktur untuk view `vw_active_borrowings`
--
DROP TABLE IF EXISTS `vw_active_borrowings`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vw_active_borrowings`  AS SELECT `bt`.`transaction_code` AS `transaction_code`, `u`.`name` AS `borrower_name`, `u`.`nik` AS `nik`, `o`.`name` AS `officer_name`, `bt`.`borrow_date` AS `borrow_date`, count(`bd`.`id`) AS `total_items`, group_concat(`e`.`code` separator ', ') AS `equipment_codes` FROM ((((`borrowing_transactions` `bt` join `users` `u` on((`bt`.`borrower_id` = `u`.`id`))) join `users` `o` on((`bt`.`officer_id` = `o`.`id`))) join `borrowing_details` `bd` on((`bt`.`id` = `bd`.`transaction_id`))) join `equipment` `e` on((`bd`.`equipment_id` = `e`.`id`))) WHERE (`bt`.`status` = 'borrowed') GROUP BY `bt`.`id` ;

-- --------------------------------------------------------

--
-- Struktur untuk view `vw_equipment_usage_history`
--
DROP TABLE IF EXISTS `vw_equipment_usage_history`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `vw_equipment_usage_history`  AS SELECT `e`.`code` AS `equipment_code`, `e`.`name` AS `equipment_name`, `et`.`name` AS `equipment_type`, `u`.`name` AS `borrower_name`, `bt`.`borrow_date` AS `borrow_date`, `rt`.`return_date` AS `return_date`, timestampdiff(HOUR,`bt`.`borrow_date`,`rt`.`return_date`) AS `usage_hours`, `rd`.`returned_condition` AS `returned_condition` FROM ((((((`equipment` `e` join `equipment_types` `et` on((`e`.`type_id` = `et`.`id`))) join `borrowing_details` `bd` on((`e`.`id` = `bd`.`equipment_id`))) join `borrowing_transactions` `bt` on((`bd`.`transaction_id` = `bt`.`id`))) join `users` `u` on((`bt`.`borrower_id` = `u`.`id`))) left join `return_transactions` `rt` on((`bt`.`id` = `rt`.`borrowing_transaction_id`))) left join `return_details` `rd` on(((`rt`.`id` = `rd`.`return_transaction_id`) and (`e`.`id` = `rd`.`equipment_id`)))) ORDER BY `e`.`code` ASC, `bt`.`borrow_date` DESC ;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD CONSTRAINT `audit_log_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `borrowing_details`
--
ALTER TABLE `borrowing_details`
  ADD CONSTRAINT `borrowing_details_equipment_id_foreign` FOREIGN KEY (`equipment_id`) REFERENCES `equipment` (`id`),
  ADD CONSTRAINT `borrowing_details_transaction_id_foreign` FOREIGN KEY (`transaction_id`) REFERENCES `borrowing_transactions` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `borrowing_transactions`
--
ALTER TABLE `borrowing_transactions`
  ADD CONSTRAINT `borrowing_transactions_borrower_id_foreign` FOREIGN KEY (`borrower_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `borrowing_transactions_officer_id_foreign` FOREIGN KEY (`officer_id`) REFERENCES `users` (`id`);

--
-- Ketidakleluasaan untuk tabel `equipment`
--
ALTER TABLE `equipment`
  ADD CONSTRAINT `equipment_image_deleted_by_foreign` FOREIGN KEY (`image_deleted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `equipment_image_uploaded_by_foreign` FOREIGN KEY (`image_uploaded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `equipment_status_id_foreign` FOREIGN KEY (`status_id`) REFERENCES `equipment_statuses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `equipment_type_id_foreign` FOREIGN KEY (`type_id`) REFERENCES `equipment_types` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `return_details`
--
ALTER TABLE `return_details`
  ADD CONSTRAINT `return_details_equipment_id_foreign` FOREIGN KEY (`equipment_id`) REFERENCES `equipment` (`id`),
  ADD CONSTRAINT `return_details_return_transaction_id_foreign` FOREIGN KEY (`return_transaction_id`) REFERENCES `return_transactions` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `return_transactions`
--
ALTER TABLE `return_transactions`
  ADD CONSTRAINT `return_transactions_borrowing_transaction_id_foreign` FOREIGN KEY (`borrowing_transaction_id`) REFERENCES `borrowing_transactions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `return_transactions_receiver_officer_id_foreign` FOREIGN KEY (`receiver_officer_id`) REFERENCES `users` (`id`);

--
-- Ketidakleluasaan untuk tabel `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
