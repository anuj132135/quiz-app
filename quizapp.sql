-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 16, 2024 at 12:19 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `quizapp`
--

-- --------------------------------------------------------

--
-- Table structure for table `css quiz`
--

CREATE TABLE `css quiz` (
  `ID` int(11) NOT NULL,
  `time` datetime NOT NULL DEFAULT current_timestamp(),
  `question` varchar(255) NOT NULL,
  `option1` varchar(255) NOT NULL,
  `option2` varchar(255) NOT NULL,
  `option3` varchar(255) NOT NULL,
  `option4` varchar(255) NOT NULL,
  `correct_answer` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `css quiz`
--

INSERT INTO `css quiz` (`ID`, `time`, `question`, `option1`, `option2`, `option3`, `option4`, `correct_answer`) VALUES
(1, '2024-12-15 20:33:05', 'What does CSS stand for?', 'Cascading Style Sheets', 'Colorful Style Sheets', 'Creative Style Sheets', 'Computer Style Sheets', 'a'),
(2, '2024-12-15 20:33:05', 'Which HTML tag is used to define an external style sheet?', '<style>', '<script>', '<link>', '<css>', 'c'),
(3, '2024-12-15 20:33:05', 'Which property is used to change the font of an element?', 'font-family', 'font-weight', 'font-style', 'text-font', 'a'),
(4, '2024-12-15 20:33:05', 'How do you change the background color of an element?', 'background-color', 'color', 'bg-color', 'background', 'a'),
(5, '2024-12-15 20:33:05', 'Which of the following is the correct syntax for adding a class to an HTML element?', '<div class=\"box\">', '<div class=\"box\"></div>', '<div id=\"box\">', '<div style=\"box\">', 'a'),
(6, '2024-12-15 20:33:05', 'Which property is used to set the text color of an element?', 'color', 'font-color', 'text-color', 'background-color', 'a'),
(7, '2024-12-15 20:33:05', 'Which CSS property controls the space between elements?', 'margin', 'padding', 'border', 'space', 'a'),
(8, '2024-12-15 20:33:05', 'Which property is used to change the text size of an element?', 'text-size', 'font-size', 'text-font', 'size', 'b'),
(9, '2024-12-15 20:33:05', 'Which of the following properties is used to add space inside an element?', 'margin', 'padding', 'space', 'gap', 'b'),
(10, '2024-12-15 20:33:05', 'How can you make an element’s content aligned to the center?', 'text-align: center;', 'align-content: center;', 'center-align: true;', 'horizontal-align: center;', 'a'),
(11, '2024-12-15 20:40:22', 'What does the display: none; property do?', 'Makes the element hidden, but still occupies space', 'Removes the element completely from the document flow', 'Makes the element visible', 'Hides the text inside an element', 'b'),
(12, '2024-12-15 20:40:22', 'Which of the following properties is used to add shadow effects to text?', 'text-shadow', 'box-shadow', 'shadow-effect', 'text-effects', 'a'),
(13, '2024-12-15 20:40:22', 'How can you make a box or element appear with rounded corners?', 'border-radius', 'corner-radius', 'border-style', 'shape-radius', 'a'),
(14, '2024-12-15 20:40:22', 'Which CSS property is used to control the visibility of an element without changing its layout?', 'visibility', 'opacity', 'display', 'z-index', 'a'),
(15, '2024-12-15 20:40:22', 'Which of the following is the correct syntax to add a hover effect on a button?', 'button:hover {}', 'button:active {}', 'hover:button {}', 'button:hover-effect {}', 'a'),
(16, '2024-12-15 20:40:22', 'What does the position: absolute; property do?', 'It positions the element relative to its nearest positioned ancestor', 'It positions the element relative to the viewport', 'It makes the element positioned in a static way', 'It removes the element from the document flow', 'a'),
(17, '2024-12-15 20:40:22', 'Which of the following properties is used to change the spacing between letters of text?', 'letter-spacing', 'text-spacing', 'word-spacing', 'font-spacing', 'a'),
(18, '2024-12-15 20:40:22', 'Which CSS property is used to specify how an element’s content is aligned in a flex', 'align-items', 'justify-content', 'flex-align', 'content-align', 'a'),
(19, '2024-12-15 20:40:22', 'What is the use of z-index in CSS?', 'It defines the stacking order of elements', 'It controls the width of elements', 'It specifies the height of an element', 'It sets the opacity of an element', 'a'),
(20, '2024-12-15 20:40:22', 'What is the correct CSS rule to make an element’s width 100% of its parent container?', 'width: 100%;', 'width: auto;', 'width: full;', 'width: 100vw;', 'a');

-- --------------------------------------------------------

--
-- Table structure for table `dashboard`
--

CREATE TABLE `dashboard` (
  `ID` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `time` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `html quiz`
--

CREATE TABLE `html quiz` (
  `ID` int(11) NOT NULL,
  `time` datetime NOT NULL DEFAULT current_timestamp(),
  `question` varchar(255) NOT NULL,
  `option1` varchar(255) NOT NULL,
  `option2` varchar(255) NOT NULL,
  `option3` varchar(255) NOT NULL,
  `option4` varchar(255) NOT NULL,
  `correct_answer` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `html quiz`
--

INSERT INTO `html quiz` (`ID`, `time`, `question`, `option1`, `option2`, `option3`, `option4`, `correct_answer`) VALUES
(1, '2024-12-15 09:35:31', 'What does HTML stand for?', 'Hyper Text Markup Language', 'Home Tool Markup Language', 'Hyperlinks and Text Markup Language', 'High-Level Markup Language', 'a'),
(2, '2024-12-15 19:52:58', 'Which HTML tag is used to define an internal style sheet?', '<script>', '<style>', '<css>', '<link>', 'b'),
(3, '2024-12-15 19:53:52', 'What is the correct HTML tag for inserting a line break?', '<lb>', '<break>', '<br>', '<line>', 'c'),
(4, '2024-12-15 19:54:49', 'Which of the following is correct to make text bold in HTML?', '<b>', '<strong>', 'Both a and b', '<bold>', 'c'),
(5, '2024-12-15 19:56:32', 'How can you make a numbered list in HTML?', '<ul>', '<ol>', '<li>', '<dl>', 'b'),
(6, '2024-12-15 19:56:32', 'Which HTML attribute is used to define inline styles?', 'class', 'style', 'font', 'styles', 'b'),
(7, '2024-12-15 20:00:42', 'Which of the following tags does not have a closing tag?', '<img>', '<p>', '<h1>', '<div>', 'a'),
(8, '2024-12-15 20:00:42', 'What is the correct syntax for creating a hyperlink in HTML?', '<a href=\"www.example.com\">Example</a>', '<a>www.example.com</a>', '<link src=\"www.example.com\">Example</link>', '<hyperlink url=\"www.example.com\">Example</hyperlink>', 'a'),
(9, '2024-12-15 20:00:42', 'Which of the following is the correct way to add a comment in HTML?', '<!-- Comment -->', '// Comment //', '/* Comment */', '** Comment **', 'a'),
(10, '2024-12-15 20:00:42', 'What is the correct HTML for creating a checkbox?', '<input type=\"checkbox\">', '<input checkbox>', '<checkbox>', '<input type=\"check\">', 'a'),
(11, '2024-12-15 20:10:50', 'Which attribute is used to provide alternative text for an image?', 'src', 'alt', 'title', 'href', 'b'),
(12, '2024-12-15 20:10:50', 'What does the <iframe> tag do in HTML?', 'Embeds another webpage into the current page', 'Creates a frame around an image', 'Displays an image', 'Links to a new page', 'a'),
(13, '2024-12-15 20:10:50', 'What is the purpose of the <meta> tag in HTML?', 'Adds a table to a page', 'Provides metadata about the HTML document', 'Links to external CSS', 'Embeds JavaScript into the page', 'b'),
(14, '2024-12-15 20:10:50', 'Which HTML tag is used to define a table row?', '<td>', '<tr>', '<table>', '<th>', 'b'),
(15, '2024-12-15 20:10:50', 'Which of the following is the correct HTML for adding a background color?', '<body bg=\"yellow\">', '<body style=\"background-color:yellow;\">', '<background>yellow</background>', '<bgstyle=\"yellow\">', 'b'),
(16, '2024-12-15 20:16:57', 'How can you specify a default value for an input field?', '<input default=\"value\">', '<input placeholder=\"value\">', '<input value=\"value\">', '<input setvalue=\"value\">', 'c'),
(17, '2024-12-15 20:16:57', 'Which HTML element is used to play audio files?', '<sound>', '<audio>', '<mp3>', '<media>', 'b'),
(18, '2024-12-15 20:16:57', 'What does the target=\"_blank\" attribute do in a hyperlink?', 'Opens the link in a new tab or window', 'Opens the link in the same tab', 'Does nothing', 'Opens the link in a popup', 'a'),
(19, '2024-12-15 20:16:57', 'Which HTML5 tag is used to specify independent, self-contained content?', '<section>', '<article>', '<div>', '<aside>', 'b'),
(20, '2024-12-15 20:16:57', 'Which of the following is the correct way to create a dropdown list?', '<select><option>Option1</option></select>', '<dropdown><option>Option1</option></dropdown>', '<list><item>Option1</item></list>', '<ul><li>Option1</li></ul>', 'a');

-- --------------------------------------------------------

--
-- Table structure for table `quizes`
--

CREATE TABLE `quizes` (
  `ID` int(11) NOT NULL,
  `Quiz name` varchar(255) NOT NULL,
  `Quiz image` varchar(255) NOT NULL,
  `time` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `quizes`
--

INSERT INTO `quizes` (`ID`, `Quiz name`, `Quiz image`, `time`) VALUES
(1, 'html', 'html-quiz.png', '2024-12-14 22:09:09'),
(2, 'css', 'css-quiz.png', '2024-12-15 09:34:19');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `ID` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `points` varchar(255) NOT NULL,
  `time` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`ID`, `name`, `email`, `points`, `time`) VALUES
(1, 'Anuj Gupta', 'anuj@gamil.com', '3', '2024-12-15 20:19:56'),
(2, 'anuj', 'anuj@gamil.com', '8', '2024-12-15 20:54:26'),
(3, 'anuj', 'anuj@gamil.com', '1', '2024-12-15 22:17:46');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `css quiz`
--
ALTER TABLE `css quiz`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `dashboard`
--
ALTER TABLE `dashboard`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `html quiz`
--
ALTER TABLE `html quiz`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `quizes`
--
ALTER TABLE `quizes`
  ADD PRIMARY KEY (`ID`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`ID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `css quiz`
--
ALTER TABLE `css quiz`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `dashboard`
--
ALTER TABLE `dashboard`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `html quiz`
--
ALTER TABLE `html quiz`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `quizes`
--
ALTER TABLE `quizes`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `ID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
