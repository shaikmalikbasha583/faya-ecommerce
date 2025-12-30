<?php
$style = '
body
		{
			background-color: #ccc;
		}
		.top-bar
		{
			height: 50px;
			background-color: #222;
			width: 100vw;
			display: block;
			position: fixed;
			top: 0px;
			left: 0px;
			right: 0px;
			clear: both;
			z-index:1000;
		}
		.left-panel
		{
			float: left;
			top: 55px;
			left: 10px;
			display: block;
			min-height: 700px;
			width: 15vw;
			position: absolute;
			height: auto;
			background-color: rgba(0,0,0,0.8);
			clear: both;
		}
		.right-panel
		{
			float: right;
			right: 10px;
			width: 82vw;
			min-height: 700px;
			height:auto;
			top: 55px;
			height: auto;
			position: absolute;
			display: block;
			background-color: #fff;
			clear: both;
			border:1px solid #ccc;
		}
		.navbar-brand
		{
			color: #fff;
			font-weight: bold;
			font-family: serif;
		}
		.top-bar > .container-fluid > .navbar-left-panel
		{
			right: 20px;
			top: 50%;
			height: 40px;
			transform: translateY(-50%);
			position: absolute;
			display: block;
			width: auto;
		}
		.navbar-left-panel > ul
		{
			list-style: none;
		}
		.navbar-left-panel > ul > li
		{
			float: right;
			display: inline-block;
			height: 30px;
			color: #fff;
			margin-right: 10px;
			padding-left: 10px ;
			padding-right: 10px ;
			margin-top: 5px;
			border-radius: 5px;
		}
		.navbar-left-panel > ul > li > a
		{
			text-decoration: none;
			font-size: 15px;
			color: #fff;
		}
		.left-panel > .brand-logo
		{
			margin: 10px;
			display: block;
		}
		.left-panel > .list-items
		{
			left: 0px;
			position: relative;
			display: block;
			background-color: #fff;
			margin-right: 10px;
			margin-left: 10px;
			padding: 5px;
			min-height: auto;
			height: auto;
		}
		.list-items > ul
		{
			text-decoration: none;
			list-style: none;
			left: 0px;
			position: relative;
		}
		.list-items > ul > li
		{
			display: block;
			height: 30px;
			background-color: #fff;
			border-radius: 2px;
			margin-right: 10px;
		}
		.list-items .item
		{
			margin: 5px;
			display: block;
			background-color: #eee;
			border:2px solid #000;
		}
		.list-items .item li
		{
			list-style: none;
			margin-left: 10px;
			height: 30px;
			padding: 2px;
			margin-bottom: 2px;
			display: block;
		}
		.list-items .item h5
		{
			font-weight: bold;
		}';
		echo $style;
?>