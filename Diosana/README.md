# Simple Veterinary Clinic System

Very simple PHP database app - easy to remember!

## Setup (3 Steps)

1. **Start XAMPP** (Apache + MySQL)
2. **Run setup**: Go to `http://localhost/sanchez/setup.php`
3. **Done!** Go to `http://localhost/sanchez/index.php`

## Simple Code Pattern

**Every file uses the same pattern:**

1. **config.php** - Database connection (just 2 lines!)
   ```php
   <?php
   $conn = new mysqli("localhost", "root", "", "clinic");
   ?>
   ```

2. **index.php** - Show data
   ```php
   require_once '../config.php';
   $result = $conn->query("SELECT * FROM TableName");
   while($row = $result->fetch_assoc()){
       echo $row['column'];
   }
   ```

3. **create.php** - Add data
   ```php
   if($_POST){
       $name = $_POST['name'];
       $conn->query("INSERT INTO TableName (column) VALUES ('$name')");
       header("location: index.php");
   }
   ```

4. **edit.php** - Edit data
   ```php
   if($_GET){ $row = $conn->query("SELECT * WHERE id=".$_GET['id'])->fetch_assoc(); }
   if($_POST){
       $conn->query("UPDATE TableName SET column='$value' WHERE id=$id");
       header("location: index.php");
   }
   ```

5. **delete.php** - Delete data
   ```php
   $conn->query("DELETE FROM TableName WHERE id=".$_GET['id']);
   header("location: index.php");
   ```

## Quick Reference

See `QUICK_REFERENCE.txt` for copy-paste code patterns!

## Files Structure

```
sanchez/
├── config.php          (Database connection)
├── setup.php           (Create database)
├── database.sql        (SQL file - optional)
├── pets/               (Same pattern for all)
│   ├── index.php
│   ├── create.php
│   ├── edit.php
│   └── delete.php
├── petowners/          (Same pattern)
├── veterinarians/      (Same pattern)
└── consultations/      (Same pattern)
```

**Remember:** All files follow the same simple pattern!
