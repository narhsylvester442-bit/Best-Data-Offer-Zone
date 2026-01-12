<?php
session_start();
if($_SESSION['role']!=='admin'){
  exit("Access denied");
}