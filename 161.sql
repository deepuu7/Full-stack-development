 NULL, NULL);

-- Deadlines copied from the Upcoming Deadlines section.
INSERT IGNORE INTO deadlines (deadline_id, deadline_title, due_date) VALUES
(1, 'HTML & CSS Workshop', '2026-12-05'),
(2, 'Python Quiz', '2026-12-12'),
(3, 'Database Assignment', '2026-12-18');

-- Media paths and descriptions copied from the Multimedia Corner.
INSERT IGNORE INTO media_items (media_id, media_title, media_type, file_path, description) VALUES
(1, 'Learning Path Image', 'image', 'images/learning-path.jpg',
 'Diagram showing Learn, Practice, Build, Review and Share.'),
(2, 'Platform Tour (Video)', 'video', 'media/platform-tour.mp4',
 'A short animated tour showing what you can do on StudyNest.'),
(3, 'Focus Music (Audio)', 'audio', 'media/study-focus-music.mp3',
 'Calm instrumental music to help you concentrate while studying.');

-- =========================
-- WEEK 3 REQUIRED SQL QUERIES
-- =========================

-- 1. View all courses
SELECT * FROM courses;

-- 2. INNER JOIN: show courses and their related resources only.
SELECT c.title AS CourseName, r.title AS ResourceName
FROM courses AS c
INNER JOIN course_resources AS cr ON c.course_id = cr.course_id
INNER JOIN resources AS r ON cr.resource_id = r.resource_id
ORDER BY c.course_id, r.resource_id;

-- 3. LEFT JOIN: show every course, including courses with no linked resources.
-- Courses without resources will show NULL in ResourceName.
SELECT c.title AS CourseName, r.title AS ResourceName
FROM courses AS c
LEFT JOIN course_resources AS cr ON c.course_id = cr.course_id
LEFT JOIN resources AS r ON cr.resource_id = r.resource_id
ORDER BY c.course_id, r.resource_id;

-- 4. JOIN resource categories to resources.
SELECT rc.category_name AS Category, r.title AS ResourceName, r.resource_url
FROM resource_categories AS rc
INNER JOIN resources AS r ON rc.category_id = r.category_id
ORDER BY rc.category_id, r.resource_id;

-- 5. Create a reusable VIEW of courses and their resources.
CREATE OR REPLACE VIEW course_resource_view AS
SELECT c.course_id, c.title AS CourseName, r.resource_id,
       r.title AS ResourceName, r.resource_url
FROM courses AS c
INNER JOIN course_resources AS cr ON c.course_id = cr.course_id
INNER JOIN resources AS r ON cr.resource_id = r.resource_id;

-- Test the VIEW
SELECT * FROM course_resource_view;

-- 6. Aggregation: count the resources linked to each course.
-- LEFT JOIN keeps courses even when they have zero resources.
SELECT c.title AS CourseName, COUNT(cr.resource_id) AS TotalResources
FROM courses AS c
LEFT JOIN course_resources AS cr ON c.course_id = cr.course_id
GROUP BY c.course_id, c.title
ORDER BY c.course_id;

-- 7. Other useful aggregate examples
SELECT COUNT(*) AS TotalCourses FROM courses;
SELECT AVG(duration_weeks) AS AverageCourseDuration FROM courses;
SELECT MIN(duration_weeks) AS ShortestCourseWeeks,
       MAX(duration_weeks) AS LongestCourseWeeks
FROM courses;

-- 8. CTE: calculate the number of resources for each course.
WITH ResourceCounts AS (
    SELECT c.course_id, c.title AS CourseName,
           COUNT(cr.resource_id) AS ResourceCount
    FROM courses AS c
    LEFT JOIN course_resources AS cr ON c.course_id = cr.course_id
    GROUP BY c.course_id, c.title
)
SELECT * FROM ResourceCounts
ORDER BY course_id;

-- 9. Check announcements, deadlines and media.
SELECT * FROM announcements ORDER BY announcement_date;
SELECT * FROM deadlines ORDER BY due_date;
SELECT * FROM media_items ORDER BY media_id;
