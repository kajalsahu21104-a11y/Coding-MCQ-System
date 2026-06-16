window.bscsSubjects = {
  'Frontend': [
    { name: 'HTML', level: 'Basic', color: 'orange-500', icon: 'fab fa-html5', questions: [
      {q:"HTML ka full form?",a:["Hyper Text Markup Language","High Text Markup Language","Hyper Transfer Markup Language","Hyper Text Making Language"],c:0},
      {q:"DOCTYPE declaration?",a:["<!DOCTYPE html>","<html>","<body>","<head>"],c:0},
      {q:"Semantic tag?",a:["div","section","span","p"],c:1},
      {q:"Head tag ka use?",a:["Content","Metadata","Styles","Scripts"],c:1},
      {q:"Self closing tag?",a:["<div/>","<img/>","<p/>","<h1/>"],c:1},
      {q:"Form method?",a:["GET","POST","Both","None"],c:2},
      {q:"Anchor tag attribute?",a:["src","href","link","url"],c:1},
      {q:"List tag ol/ul?",a:["Ordered/Unordered","Option List","Outer List","Option Unordered"],c:0},
      {q:"Meta charset?",a:["UTF-8","ASCII","Unicode","HTML"],c:0},
      {q:"Table tag?",a:["table","div","section","article"],c:0}
    ]},
    { name: 'CSS', level: 'Basic', color: 'blue-500', icon: 'fab fa-css3-alt', questions: [
      {q:"CSS ka full form?",a:["Cascading Style Sheets","Color Style Sheets","Creative Style Sheets","Computer Style Sheets"],c:0},
      {q:"Selector type?",a:["Class","ID","Tag","All"],c:3},
      {q:"Box model?",a:["Content+Padding+Border+Margin","Width+Height","Padding+Margin","Border+Content"],c:0},
      {q:"Flexbox property?",a:["display:flex","float:left","position:relative","margin:auto"],c:0},
      {q:"Color format?",a:["rgb()","hex","#rgb","All"],c:3},
      {q:"Pseudo class?",a:[":hover",":active",":focus",":link"],c:3},
      {q:"Position types?",a:["static","relative","absolute","fixed","sticky"],c:4},
      {q:"Media query use?",a:["Responsive","Animations","Transitions","Flexbox"],c:0},
      {q:"Z-index use?",a:["Stacking order","Position","Animation","Color"],c:0},
      {q:"Transform property?",a:["rotate()","scale()","translate()","skew()","All"],c:4}
    ]},
    { name: 'JavaScript', level: 'Intermediate', color: 'yellow-500', icon: 'fab fa-js', questions: 15 },
    // Add more subjects with 10 questions each...
  ],
  'Backend': [
    // 10 questions per subject
  ],
  'Database': [
    // 10 questions per subject
  ]
};

window.userResults = JSON.parse(localStorage.getItem('bscsResults')) || {};
