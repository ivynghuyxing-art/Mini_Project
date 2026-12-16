-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: 127.0.0.1    Database: management_system
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Current Database: `management_system`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `management_system` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;

USE `management_system`;

--
-- Table structure for table `book`
--

DROP TABLE IF EXISTS `book`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `book` (
  `book_id` int(11) NOT NULL AUTO_INCREMENT,
  `category_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `author` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `image` varchar(255) NOT NULL,
  `quantity` int(11) NOT NULL,
  `available_quantity` int(11) NOT NULL,
  PRIMARY KEY (`book_id`),
  KEY `category_id` (`category_id`),
  CONSTRAINT `category_id` FOREIGN KEY (`category_id`) REFERENCES `category` (`category_id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `book`
--

LOCK TABLES `book` WRITE;
/*!40000 ALTER TABLE `book` DISABLE KEYS */;
INSERT INTO `book` VALUES (1,1,'Harry potter','jouyee','fantastic','',12,1),(2,1,'Kitten story','Ho Jou Yee','Talking about kitten life','6b06eae085c93.jpg',13,10),(3,1,'Momo','Joey','Momo life','6b0706768795f.jpg',20,18),(4,2,'Hello Kitty','joey','Hello kitty life','6b070a4903ad4.jpg',23,21),(5,3,'cute apple','Ho Jou Yee','apple story','6b0fb52c70ee7.jpg',23,23);
/*!40000 ALTER TABLE `book` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `borrowing`
--

DROP TABLE IF EXISTS `borrowing`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `borrowing` (
  `borrowing_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `borrow_date` date NOT NULL,
  `due_date` date NOT NULL,
  `return_date` date DEFAULT NULL,
  `status` varchar(20) NOT NULL,
  `fine_amount` decimal(8,2) NOT NULL,
  PRIMARY KEY (`borrowing_id`),
  KEY `user_id` (`user_id`),
  KEY `book_id` (`book_id`),
  CONSTRAINT `fk_borrowing_book_id` FOREIGN KEY (`book_id`) REFERENCES `book` (`book_id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_borrowing_user_id` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `borrowing`
--

LOCK TABLES `borrowing` WRITE;
/*!40000 ALTER TABLE `borrowing` DISABLE KEYS */;
INSERT INTO `borrowing` VALUES (1,17,1,'2026-11-16','2026-11-21','2026-11-25','RETURN',5.00),(2,1,1,'2026-11-20','2026-12-01',NULL,'PENDING',0.00),(4,13,1,'2026-11-20','2026-11-23',NULL,'PENDING',0.00),(5,13,1,'2026-10-09','2026-10-12',NULL,'PENDING',0.00),(6,17,2,'2026-11-25','2026-11-29','2026-11-25','RETURN',0.00),(7,17,3,'2026-11-26','2026-11-30','2026-11-26','RETURN',0.00),(8,17,4,'2026-11-26','2026-11-28',NULL,'RETURN_REQUESTED',0.00),(9,17,2,'2026-11-26','2026-12-01','2026-12-02','RETURN',5.00),(10,17,2,'2026-12-01','2026-12-02','2026-12-03','RETURN',5.00),(11,17,3,'2026-12-01','2026-12-02','2026-12-03','RETURN',5.00),(12,17,1,'2026-12-01','2026-12-02','2026-12-03','RETURN',5.00);
/*!40000 ALTER TABLE `borrowing` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `category`
--

DROP TABLE IF EXISTS `category`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `category` (
  `category_id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  PRIMARY KEY (`category_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `category`
--

LOCK TABLES `category` WRITE;
/*!40000 ALTER TABLE `category` DISABLE KEYS */;
INSERT INTO `category` VALUES (1,'Fantastic'),(2,'Lifestyle'),(3,'homestyle');
/*!40000 ALTER TABLE `category` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `conversation`
--

DROP TABLE IF EXISTS `conversation`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `conversation` (
  `conversation_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`conversation_id`),
  KEY `fk_conversation_user_id` (`user_id`),
  CONSTRAINT `fk_conversation_user_id` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `conversation`
--

LOCK TABLES `conversation` WRITE;
/*!40000 ALTER TABLE `conversation` DISABLE KEYS */;
INSERT INTO `conversation` VALUES (1,17,'2026-11-21 00:48:41'),(2,17,'2026-11-21 00:50:26'),(3,17,'2026-11-21 00:56:39'),(4,17,'2026-11-21 01:12:32'),(5,17,'2026-11-21 03:02:24'),(6,17,'2026-11-21 03:21:01'),(7,17,'2026-11-21 03:40:10'),(8,17,'2026-11-21 03:40:42'),(9,17,'2026-11-21 03:41:22'),(10,17,'2026-11-21 03:49:11'),(11,17,'2026-11-21 14:05:18'),(12,17,'2026-11-26 11:33:29'),(13,17,'2026-11-27 22:34:40'),(14,17,'2026-12-03 23:15:41'),(15,17,'2026-12-03 23:16:25'),(16,17,'2026-12-03 23:16:44'),(17,17,'2026-12-03 23:18:40'),(18,17,'2026-12-03 23:22:13'),(19,17,'2026-12-03 23:26:57'),(20,17,'2026-12-03 23:27:25'),(21,17,'2026-12-03 23:28:05');
/*!40000 ALTER TABLE `conversation` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `feedback`
--

DROP TABLE IF EXISTS `feedback`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `feedback` (
  `feedback_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `rating` int(11) NOT NULL,
  `comment` text NOT NULL,
  `feedback_date` date NOT NULL,
  PRIMARY KEY (`feedback_id`),
  KEY `user_id` (`user_id`),
  KEY `book_id` (`book_id`),
  CONSTRAINT `fk_feedback_book_id` FOREIGN KEY (`book_id`) REFERENCES `book` (`book_id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_feedback_user_id` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `feedback`
--

LOCK TABLES `feedback` WRITE;
/*!40000 ALTER TABLE `feedback` DISABLE KEYS */;
INSERT INTO `feedback` VALUES (1,17,2,5,'No good','2026-11-25');
/*!40000 ALTER TABLE `feedback` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fine`
--

DROP TABLE IF EXISTS `fine`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fine` (
  `fine_id` int(11) NOT NULL AUTO_INCREMENT,
  `borrowing_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `reason` varchar(255) NOT NULL,
  `payment_status` varchar(20) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `paid_at` datetime NOT NULL,
  PRIMARY KEY (`fine_id`),
  KEY `borrowing_id` (`borrowing_id`),
  CONSTRAINT `fk_fine_borrowing_id` FOREIGN KEY (`borrowing_id`) REFERENCES `borrowing` (`borrowing_id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fine`
--

LOCK TABLES `fine` WRITE;
/*!40000 ALTER TABLE `fine` DISABLE KEYS */;
INSERT INTO `fine` VALUES (1,1,5.00,'Member late return book','Paid','0000-00-00 00:00:00','2026-12-02 21:32:46'),(2,9,5.00,'Member late return book','Paid','0000-00-00 00:00:00','2026-12-02 22:38:47'),(3,10,5.00,'Member late return book','Paid','0000-00-00 00:00:00','2026-12-03 12:01:18'),(4,11,5.00,'Member late return book','Paid','0000-00-00 00:00:00','2026-12-03 12:37:04'),(5,12,5.00,'Member late return book','Paid','0000-00-00 00:00:00','2026-12-03 13:45:16'),(6,7,5.00,'Member not return','Unpaid','2026-12-01 21:22:14','2026-12-08 14:22:14'),(7,11,10.00,'Damage book','Unpaid','2026-12-09 12:33:42','0000-00-00 00:00:00'),(8,9,10000.00,'no','Paid','2026-12-09 13:57:28','2026-12-09 14:16:09'),(9,2,10.00,'Book damaged','Unpaid','2026-12-09 13:58:41','0000-00-00 00:00:00'),(10,1,5.00,'Damaged','Paid','2026-12-09 14:14:40','2026-12-09 14:15:42'),(11,12,6.00,'daamged','Unpaid','2026-12-09 14:17:28','0000-00-00 00:00:00');
/*!40000 ALTER TABLE `fine` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `message`
--

DROP TABLE IF EXISTS `message`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `message` (
  `message_id` int(11) NOT NULL AUTO_INCREMENT,
  `conversation_id` int(11) NOT NULL,
  `sender_type` enum('member','ai') NOT NULL,
  `message_content` text NOT NULL,
  `sent_at` datetime NOT NULL,
  PRIMARY KEY (`message_id`),
  KEY `fk_message_conversation_id` (`conversation_id`),
  CONSTRAINT `fk_message_conversation_id` FOREIGN KEY (`conversation_id`) REFERENCES `conversation` (`conversation_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=51 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `message`
--

LOCK TABLES `message` WRITE;
/*!40000 ALTER TABLE `message` DISABLE KEYS */;
INSERT INTO `message` VALUES (1,2,'member','hi','2026-11-21 00:50:27'),(2,2,'ai','Hello! 👋 Welcome to the Story Vault. How can I assist you today? Whether you’re looking for a book recommendation, need help with a reservation, want to know our borrowing policies, or have any other library‑related question, I’m here to help!','2026-11-21 00:50:27'),(3,2,'member','how can i borrow','2026-11-21 00:50:38'),(4,2,'ai','Sure thing! Here’s a quick guide to borrowing books (or any other items) from Story Vault:\n\n---\n\n### 1️⃣ Get a Library Card\n| What you need | How to get it |\n|---------------|---------------|\n| **Proof of identity** (driver’s license, state ID, or passport) | Bring it to the front desk or upload a clear photo through the **Story Vault Member Portal**. |\n| **Proof of address** (utility bill, lease, or a recent bank statement) | Same as above – a digital copy works. |\n| **Age requirement** | Anyone 12 + can get a standard card. If you’re under 12, a parent/guardian can get a **Junior Card** linked to their account. |\n| **Fee** | **Free** for residents of our service area. Non‑residents can apply for a **Visitor Card** for a $5 annual fee. |\n\n*Once your application is approved (usually within a few minutes online, or the same day in‑person), you’ll receive a barcode card that you can print, save on your phone, or pick up at the desk.*\n\n---\n\n### 2️⃣ Find Something You Want\n- **In‑person:** Browse the shelves or use the self‑service kiosks to search the catalog.\n- **Online:** Log into the **Story Vault Member Portal** or use the **Story Vault App** → “Search Catalog.”  \n  *You can filter by format (print, ebook, audiobook, DVD, etc.), language, genre, and availability.*\n\n---\n\n### 3️⃣ Check Out the Item\n| Method | Steps |\n|--------|-------|\n| **At the circulation desk** | Hand the item (or its barcode) to the librarian. Show your library card. They’ll scan it and give you a receipt with the due date. |\n| **Self‑checkout kiosk** | Scan your card, then scan the item’s barcode. The machine prints a receipt (or you can get an e‑receipt via email/text). |\n| **Online (e‑books/audiobooks)** | Click “Borrow” in the portal or app. The title will appear instantly in your **Loans** shelf. You can start','2026-11-21 00:50:38'),(5,3,'member','hi','2026-11-21 00:56:39'),(6,3,'ai','Hello! 👋 Welcome to Story Vault. How can I assist you today? Whether you’re looking for a book recommendation, need help with a reservation, or have questions about borrowing policies, I’m here to help!','2026-11-21 00:56:40'),(7,3,'member','how can i borrow','2026-11-21 00:56:45'),(8,3,'ai','### How to Borrow Books at Story Vault 📚\n\nBelow is a quick‑step guide for **both physical books** (the ones on our shelves) and **digital titles** (e‑books & audiobooks).\n\n---\n\n## 1️⃣ Make Sure You’re a Member\n| What you need | How to get it |\n|---------------|---------------|\n| **Valid library card** (or a temporary “guest pass” if you’re visiting) | • **In‑person:** Bring a photo ID and proof of address to the front desk. <br>• **Online:** Sign up on our website → “Create Account” → Fill in name, email, address, and upload a scan of your ID. You’ll receive a digital card within a few minutes. |\n| **Active account** (no unpaid fines > $10) | Check your account status on the “My Account” page or ask a staff member. |\n\n---\n\n## 2️⃣ Find a Title You Want\n\n### A. Physical books\n1. **Search** the catalog (website, app, or the public computer terminals).  \n2. **Check availability** – the record will show:  \n   *“Available – Shelf X”* or *“Checked out – due MM/DD, 2 holds placed.”*  \n3. **Note the call number** (e.g., **823.914 FIC Smi**) – you’ll need it to locate the book on the shelves.\n\n### B. Digital titles (e‑books & audiobooks)\n1. Use the **e‑collection** tab in the catalog.  \n2. Click **“Borrow”** – the title will be added instantly to your “Loans” list in the app (OverDrive, Libby, or our native reader).\n\n---\n\n## 3️⃣ Borrowing the Book\n\n### Physical books – **In‑person**\n| Step | What to do |\n|------|------------|\n| **a.** Go to the **Circulation Desk** (or the self‑checkout kiosk if you have a card with a barcode). |\n| **b.** Scan your library card **and** the book’s barcode. |\n| **c.','2026-11-21 00:56:45'),(9,3,'member','how to add book in wishlist','2026-11-21 00:57:16'),(10,3,'ai','### Adding a Book to Your **Wish‑List** (a.k.a. “Save for Later”)  \n\nStory Vault lets you keep a personal wish‑list of titles you’d like to read later, whether they’re currently checked out, on hold, or just on your radar. Below are the step‑by‑step instructions for the **Web Catalog**, the **Mobile App**, and the **Self‑Service Kiosk**.\n\n---\n\n## 1️⃣ From the **Story Vault Website** (desktop or mobile browser)\n\n| Step | Action |\n|------|--------|\n| **1. Sign in** | Click **“Log In”** at the top‑right and enter your library card number + PIN (or your email/password if you use a digital card). |\n| **2. Search** | Use the search bar to find the title you want. You can search by title, author, ISBN, or keyword. |\n| **3. Open the record** | Click the book’s title to view its full record page. |\n| **4. Locate the wish‑list button** | On the right‑hand side (or under the “Quick actions” bar on mobile) you’ll see a heart‑shaped icon labeled **“Add to Wish‑List”** or **“Save for Later.”** |\n| **5. Click it** | The icon turns solid (or the text changes to “In Wish‑List”). A small toast message will confirm: *“Title added to your Wish‑List.”* |\n| **6. View/Manage** | Go to **My Account → Wish‑List** to see all saved titles, remove items, or place a hold directly from there. |\n\n---\n\n## 2️⃣ From the **Story Vault Mobile App** (iOS / Android)\n\n1. **Open the app** and sign in (if you haven’t already).  \n2. Tap the **🔍 Search** icon and find the book.  \n3. On the book’s detail screen, tap the **❤️ Heart** button labeled **“Save”** or **“Add to','2026-11-21 00:57:16'),(11,4,'member','hi','2026-11-21 01:12:33'),(12,4,'ai','Hello! 👋 How can I help you today? Whether you’re looking for a book recommendation, need help with a reservation, or have any questions about our library services, just let me know!','2026-11-21 01:12:33'),(13,5,'member','hi','2026-11-21 03:02:25'),(14,5,'ai','Hello! 👋\n\nI’ve checked your library account, and currently there are no borrowing records, reservation records, fine records, or wishlist items linked to your profile.\n\nIf you have any questions or need help with something else—like finding a book, making a reservation, or understanding the library services—just let me know! I\'m happy to help.','2026-11-21 03:02:25'),(15,5,'member','what inside my wishlist','2026-11-21 03:02:50'),(16,5,'ai','Your wishlist is currently empty—there are no books or items saved in it at the moment. If you’d like to add something, just let me know the title (or author, genre, etc.) and I’ll help you add it to your wishlist! 😊','2026-11-21 03:02:50'),(17,6,'member','hi','2026-11-21 03:21:02'),(18,6,'ai','Hello! I\'m the **Story Vault Assistant**. I’m here to help you with any library‑related information, such as:\n\n- Book details  \n- Your borrowing records  \n- Your reservation records  \n- Any fines you may have  \n- Your wishlist  \n\nAt the moment, your account doesn’t have any borrowing, reservation, fine, or wishlist records. If you’d like to explore books, place a reservation, or need help with anything else, just let me know!','2026-11-21 03:21:02'),(19,10,'member','hi','2026-11-21 03:49:13'),(20,10,'ai','Hello! I\'m the **Story Vault Assistant**. I can help you with:\n\n- Book information  \n- Your borrowing records  \n- Your reservation records  \n- Your fine records  \n- Your wishlist records  \n\nAccording to the current database, you don’t have any borrowing, reservation, fine, or wishlist records at the moment. If you’d like to search for books, place a reservation, or anything else, just let me know!','2026-11-21 03:49:13'),(21,10,'member','hi、','2026-11-21 03:53:52'),(22,10,'ai','こんにちは！私は **Story Vault アシスタント** です。以下のことをお手伝いできます：\n\n- 書籍情報の検索  \n- あなたの貸出記録の確認  \n- 予約記録の確認・新規予約  \n- 未払いの延滞金の確認  \n- ウィッシュリストの管理  \n\n現在のデータベースを見ると、**貸出記録、予約記録、延滞金、ウィッシュリストはどれもありません**。何か探している本があったり、予約したい本があれば教えてくださいね！','2026-11-21 03:53:52'),(23,10,'member','hi','2026-11-21 03:53:57'),(24,10,'ai','Hello again! I’m the **Story Vault Assistant**. I’m here to help you with any library‑related information—book searches, borrowing history, reservations, fines, or your wishlist. Since your current records are all empty, just let me know what you’d like to do or ask about, and I’ll gladly assist!','2026-11-21 03:53:57'),(25,10,'member','你好','2026-11-21 03:54:03'),(26,10,'ai','你好！我是 **Story Vault 助手**，可以帮助你查询和管理以下内容：\n\n- 书籍信息  \n- 你的借阅记录  \n- 预约记录  \n- 罚款记录（包括未付款状态的说明）  \n- 心愿单记录  \n\n根据当前数据库，你目前 **没有任何借阅、预约、罚款或心愿单记录**。如果你想查询书籍、进行预约、查看或添加心愿单，或者有其他任何需求，请告诉我，我很乐意帮忙！','2026-11-21 03:54:03'),(27,11,'member','hi','2026-11-21 14:05:19'),(28,11,'ai','Hello! I\'m the **Story Vault Assistant**. I can help you with:\n\n- Book information  \n- Your borrowing records  \n- Your reservation records  \n- Your fine records  \n- Your wishlist records  \n\nAccording to the current database, you don’t have any borrowing, reservation, fine, or wishlist records at the moment. If you’d like to explore books, make a reservation, or need anything else, just let me know!','2026-11-21 14:05:19'),(29,12,'member','hi','2026-11-26 11:33:30'),(30,12,'ai','Hello! I’m the **Story Vault Assistant**. I’m here to help you with your library information, including:\n\n- Book information  \n- Your borrowing records  \n- Reservation records  \n- Fine records  \n- Wishlist records  \n\nJust let me know what you’d like to check or any question you have!','2026-11-26 11:33:30'),(31,13,'member','hi','2026-11-27 22:34:41'),(32,13,'ai','Hello! I’m the **Story Vault Assistant** – here to help you with your library account. I can provide information about:\n\n- **Book borrowing records**\n- **Reservation records**\n- **Fine records**\n- **Wishlist records**\n\nJust let me know what you’d like to check, and I’ll pull up the details for you!','2026-11-27 22:34:41'),(33,13,'member','fine','2026-11-27 22:34:47'),(34,13,'ai','Here’s the information about your fines:\n\n| Fine ID | Borrowing ID | Amount | Reason | Payment Status |\n|--------|--------------|--------|--------|----------------|\n| 1 | 1 | **$5.00** | Member late return book | **Unpaid** |\n\n**What this means**\n\n- The fine of **$5.00** was generated because the book from borrowing #1 was returned after its due date.\n- The **payment_status** is **“Unpaid,”** so the library has not yet received payment for this fine.\n\n**How to settle the fine**\n\n1. Visit the library front desk or use the online payment portal (if available) and provide the fine ID #1.  \n2. Once the payment is processed, the status will change to **“Paid,”** and the fine will be cleared from your account.\n\nIf you have any other questions—such as about your borrowing history, wishlist, or reservations—just let me know!','2026-11-27 22:34:47'),(35,14,'member','Can you recommend a popular book for me?','2026-12-03 23:15:42'),(36,14,'ai','**Story Vault Assistant** here! 👋  \n\nI’m happy to help you find a great read. At the moment I only have information about the books you’ve borrowed (IDs 1‑4), but I don’t have the titles or details of the library’s catalogue to suggest a specific “popular” title.\n\nCould you tell me a little more about what you enjoy? For example:\n\n- A favorite genre (mystery, fantasy, science‑fiction, romance, etc.)  \n- An author you like  \n- A type of story you’re in the mood for (adventure, thriller, historical, etc.)\n\nWith a bit more detail I can point you toward a popular book that matches your tastes. 🌟','2026-12-03 23:15:42'),(37,15,'member','what a popular book','2026-12-03 23:16:26'),(38,15,'ai','Hello! I’m the **Story Vault Assistant**. I can help you with information about your borrowing, reservations, fines, and wishlist.\n\nAt the moment, I only have data on the books you’ve borrowed (identified by their `book_id`s), but I don’t have the titles or any information about which books are currently popular in the library. \n\nIf you let me know a specific book title or the `book_id` you’re interested in, I can tell you about your own borrowing history with it. Otherwise, feel free to ask about any of your records, and I’ll be happy to help!','2026-12-03 23:16:26'),(39,16,'member','What book i borrowed at this month?','2026-12-03 23:16:46'),(40,16,'ai','**Story Vault Assistant here!**  \n\nBelow are the books you borrowed during **December 2026** (the current month). The information is taken directly from your borrowing history.\n\n| Borrowing ID | Book ID | Borrow Date | Due Date | Return Date | Status | Fine (USD) |\n|--------------|---------|------------|----------|-------------|--------|------------|\n| 10 | 2 | 2026‑12‑01 | 2026‑12‑02 | ','2026-12-03 23:16:46'),(41,16,'member','can u recommend a book for me?','2026-12-03 23:17:37'),(42,16,'ai','Sure! I’d love to suggest something you’ll enjoy, but I need a little more information about your tastes.  \n\nCould you tell me which of these you prefer?\n\n- A particular genre (e.g., mystery, science‑fiction, romance, fantasy, non‑fiction, etc.)  \n- A favorite author or a book you’ve liked recently  \n- Whether you’re in the mood for something short and light or a longer, immersive read  \n\nLet me know, and I’ll recommend a title that matches your interests!','2026-12-03 23:17:37'),(43,16,'member','i like a category more about fantastic','2026-12-03 23:17:52'),(44,16,'ai','**Story Vault Assistant – Recommendation**\n\nSince you’re interested in “fantastic” (fantasy) reads, here are a few titles that many readers love and that fit a range of moods and lengths:\n\n| Title | Author | Why It’s a Great Fantasy Pick |\n|-------|--------|------------------------------|\n| **The Name of the Wind** | Patrick Rothfuss | A beautifully written, character‑driven story about a gifted young musician‑wizard who becomes a legend. Perfect if you enjoy deep world‑building and lyrical prose. |\n| **The Lies of Locke Lamora** | Scott Lynch | A fast‑paced heist tale set in a richly imagined city of thieves. Great for readers who like clever dialogue, witty banter, and a touch of dark humor. |\n| **Uprooted** | Naomi Novik | A standalone novel that blends Eastern European folklore with a strong, relatable heroine. Ideal if you prefer a shorter, magical‑realism‑flavored adventure. |\n| **The Fifth Season** | N.K. Jemisin | The first book of the *Broken Earth* trilogy, offering a fresh take on magic, survival, and societal collapse. Excellent for readers who appreciate inventive magic systems and complex characters. |\n| **Spice & Wolf** (light novel) | Isuna Hasekura | A charming series about a traveling merchant and a wolf‑spirit goddess. Light, whimsical, and perfect for a relaxed reading session. |\n| **The Hobbit** | J.R.R. Tolkien | The classic quest story that introduced Middle‑Earth. If you haven’t read it (or want a refresher), it’s a timeless adventure that’s quick to finish. |\n\n**How to get a copy**\n\n- **Physical copy** – Check our library’s catalogue (you can search by title or author on the library portal).  \n- **e‑book** – Many of these titles are available through our digital lending service; just request them via the member portal.  \n','2026-12-03 23:17:52'),(45,17,'member','recommend a book that a category is fantastic for me','2026-12-03 23:18:42'),(46,17,'ai','**Hello! I’m the Story Vault Assistant.**  \nI can help you with:\n\n- Book information  \n- Your borrowing records  \n- Reservations  \n- Fine details  \n- Wishlist items  \n\n---\n\n### 📚 Book Recommendation – Fantastic (Fantasy) Category  \n\nIf you’re looking for a fantastic (fantasy) read, here are a few titles that many members love:\n\n| Title | Author | Why you might like it |\n|-------|--------|-----------------------|\n| *The Name of the Wind* | Patrick Rothfuss | A beautifully written tale of a gifted young magician’s life, full of mystery and adventure. |\n| *The Way of Kings* | Brandon Sanderson | An epic saga with intricate world‑building, compelling characters, and a magic system that feels fresh. |\n| *Uprooted* | Naomi Novik | A standalone novel that blends folklore with a strong heroine and a touch of dark enchantment. |\n| *The Priory of the Orange Tree* | Samantha Shannon | A sprawling, dragon‑filled fantasy with political intrigue and diverse characters. |\n| *Mistborn: The Final Empire* | Brandon Sanderson | A heist‑','2026-12-03 23:18:42'),(47,18,'member','What book i borrowed at this month?','2026-12-03 23:22:15'),(48,18,'ai','**Hello! I’m the Story Vault Assistant.** I can help you see what you’ve borrowed this month.\n\n### Books you borrowed in **December 2026**\n\n| Borrowing ID | Book ID | Borrow date | Due date | Return date | Status | Fine | Fine paid? |\n|--------------|---------|------------|----------|------------|--------|------|------------|\n| 10 | 2 | 2026‑12‑01 | 2026‑12‑02 | 2026‑12‑03 | RETURN','2026-12-03 23:22:15'),(49,21,'member','can u recommend fantastic book for me','2026-12-03 23:28:08'),(50,21,'ai','**Story Vault Assistant here!** I’m happy to help you find a great read.\n\nBased on the books currently available in our collection, here are the titles that belong to the **Fantastic** category:\n\n| Title | Author |\n|-------|--------|\n| **Harry potter** | jouyee |\n| **Kitten story** | Ho Jou Yee |\n| **Momo** | Joey |\n\nThese three books are all listed under the “Fantastic” genre in our library. Let me know if you’d like more details about any of them, want to place a reservation, or need help with anything else!','2026-12-03 23:28:08');
/*!40000 ALTER TABLE `message` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reservation`
--

DROP TABLE IF EXISTS `reservation`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `reservation` (
  `reservation_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `reservation_date` date NOT NULL,
  `expiry_date` date DEFAULT NULL,
  `status` varchar(20) NOT NULL,
  PRIMARY KEY (`reservation_id`),
  KEY `user_id` (`user_id`),
  KEY `book_id` (`book_id`),
  CONSTRAINT `fk_reservation_book_id` FOREIGN KEY (`book_id`) REFERENCES `book` (`book_id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_reservation_user_id` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reservation`
--

LOCK TABLES `reservation` WRITE;
/*!40000 ALTER TABLE `reservation` DISABLE KEYS */;
/*!40000 ALTER TABLE `reservation` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `token`
--

DROP TABLE IF EXISTS `token`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `token` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `expire` datetime NOT NULL,
  `user_id` int(11) NOT NULL,
  `token_type` varchar(50) NOT NULL,
  `verification_code` varchar(10) NOT NULL,
  `is_used` tinyint(1) NOT NULL,
  `created_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4694888 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `token`
--

LOCK TABLES `token` WRITE;
/*!40000 ALTER TABLE `token` DISABLE KEYS */;
INSERT INTO `token` VALUES (1,'2026-11-20 00:03:06',6,'email_verification','590679',0,'2026-11-19 23:53:06'),(2,'2026-11-20 00:22:46',12,'email_verification','724886',0,'2026-11-20 00:12:46'),(3,'2026-11-20 00:24:06',13,'email_verification','141729',1,'2026-11-20 00:14:06'),(4,'2026-11-20 00:30:21',14,'email_verification','226580',1,'2026-11-20 00:20:21'),(5,'2026-11-20 00:43:31',15,'email_verification','285848',0,'2026-11-20 00:33:31'),(6,'2026-11-20 00:44:08',16,'email_verification','517277',0,'2026-11-20 00:34:08'),(7,'2026-11-20 00:58:39',17,'email_verification','976671',1,'2026-11-20 00:48:39'),(4694885,'2026-11-21 14:15:00',18,'','',0,'0000-00-00 00:00:00'),(4694886,'2026-11-21 15:04:52',19,'email_verification','096833',0,'2026-11-21 14:54:52'),(4694887,'2026-11-21 15:05:46',20,'email_verification','685984',1,'2026-11-21 14:55:46');
/*!40000 ALTER TABLE `token` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user`
--

DROP TABLE IF EXISTS `user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user` (
  `user_id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(100) NOT NULL,
  `profile_photo` varchar(255) NOT NULL,
  `valid` tinyint(1) NOT NULL,
  `email_verified` tinyint(1) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user`
--

LOCK TABLES `user` WRITE;
/*!40000 ALTER TABLE `user` DISABLE KEYS */;
INSERT INTO `user` VALUES (1,'Emily','emilychng8868@gmail.com','53ac64aaf5c880b408d34450e1807a61a61fa243','','',0,0,NULL),(3,'Ivy','hojouyee@gmail.com','fa5ae93dd34a3ef44f2b8051fdb0eb130f1cfcfa','member','6afc4577e0bc8.jpg',0,0,NULL),(12,'Ivy','ngivy92@gmail.com','fa5ae93dd34a3ef44f2b8051fdb0eb130f1cfcfa','member','',0,0,'2024-12-06 23:59:49'),(13,'Ivy','ngivy0912@gmail.com','fa5ae93dd34a3ef44f2b8051fdb0eb130f1cfcfa','member','',1,1,'2026-11-12 00:00:24'),(14,'huyxing','xinghuy70@gmail.com','fa5ae93dd34a3ef44f2b8051fdb0eb130f1cfcfa','member','',1,1,NULL),(16,'Ivy','ngoswlad73@gmail.com','fa5ae93dd34a3ef44f2b8051fdb0eb130f1cfcfa','member','',0,0,'2024-12-06 23:59:59'),(17,'Ivy','fuquangong@gmail.com','fa5ae93dd34a3ef44f2b8051fdb0eb130f1cfcfa','member','6affb8e5c10ba.jpg',1,1,'2026-11-19 23:12:55'),(20,'Ivy','ivynghuyxingivy@gmail.com','fa5ae93dd34a3ef44f2b8051fdb0eb130f1cfcfa','admin\r\n','',1,1,NULL);
/*!40000 ALTER TABLE `user` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `wishlist`
--

DROP TABLE IF EXISTS `wishlist`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `wishlist` (
  `wishlist_id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `added_date` date NOT NULL,
  PRIMARY KEY (`wishlist_id`),
  KEY `user_id` (`user_id`),
  KEY `book_id` (`book_id`),
  CONSTRAINT `fk_wishlist_book_id` FOREIGN KEY (`book_id`) REFERENCES `book` (`book_id`) ON UPDATE CASCADE,
  CONSTRAINT `fk_wishlist_user_id` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `wishlist`
--

LOCK TABLES `wishlist` WRITE;
/*!40000 ALTER TABLE `wishlist` DISABLE KEYS */;
/*!40000 ALTER TABLE `wishlist` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping events for database 'management_system'
--

--
-- Dumping routines for database 'management_system'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-10 11:39:34
