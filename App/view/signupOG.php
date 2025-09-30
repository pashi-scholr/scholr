<?php
//error_reporting(0);
//use Google\Cloud\Translate\V2\TranslateClient;
include_once('head.php'); ?>

	<style type="text/css"> * {margin:0; padding:0; text-indent:0; }
 .s1 { color: black; font-family:"Arial Black", sans-serif; font-style: normal; font-weight: normal; text-decoration: none; font-size: 22pt; }
 .s2 { color: black; font-family:"Times New Roman", serif; font-style: italic; font-weight: bold; text-decoration: none; font-size: 12pt; }
 .p, p { color: black; font-family:"Times New Roman", serif; font-style: normal; font-weight: normal; text-decoration: none; font-size: 12pt; margin:0pt; }
 .s4 { color: black; font-family:"Arial Black", sans-serif; font-style: normal; font-weight: normal; text-decoration: none; font-size: 14pt; }
 h1 { color: black; font-family:"Times New Roman", serif; font-style: normal; font-weight: bold; text-decoration: none; font-size: 12pt; }
 .s5 { color: black; font-family:"Arial Black", sans-serif; font-style: normal; font-weight: normal; text-decoration: underline; font-size: 14pt; }
 li {display: block; }
 #l1 {padding-left: 0pt;counter-reset: c1 1; }
 #l1> li>*:first-child:before {counter-increment: c1; content: counter(c1, decimal)". "; color: black; font-family:"Arial Black", sans-serif; font-style: normal; font-weight: normal; text-decoration: none; font-size: 14pt; }
 #l1> li:first-child>*:first-child:before {counter-increment: c1 0;  }
 #l2 {padding-left: 0pt; }
 #l2> li>*:first-child:before {content: " "; color: black; font-family:Symbol, serif; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l3 {padding-left: 0pt; }
 #l3> li>*:first-child:before {content: " "; color: black; font-family:Symbol, serif; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l4 {padding-left: 0pt; }
 #l4> li>*:first-child:before {content: "o "; color: black; font-family:"Courier New", monospace; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l5 {padding-left: 0pt;counter-reset: c2 1; }
 #l5> li>*:first-child:before {counter-increment: c2; content: counter(c1, decimal)"."counter(c2, decimal)" "; color: black; font-family:"Times New Roman", serif; font-style: normal; font-weight: bold; text-decoration: none; font-size: 12pt; }
 #l5> li:first-child>*:first-child:before {counter-increment: c2 0;  }
 #l6 {padding-left: 0pt; }
 #l6> li>*:first-child:before {content: " "; color: black; font-family:Symbol, serif; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l7 {padding-left: 0pt; }
 #l7> li>*:first-child:before {content: "o "; color: black; font-family:"Courier New", monospace; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l8 {padding-left: 0pt; }
 #l8> li>*:first-child:before {content: " "; color: black; font-family:Symbol, serif; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l9 {padding-left: 0pt; }
 #l9> li>*:first-child:before {content: "o "; color: black; font-family:"Courier New", monospace; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l10 {padding-left: 0pt; }
 #l10> li>*:first-child:before {content: "o "; color: black; font-family:"Courier New", monospace; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l11 {padding-left: 0pt; }
 #l11> li>*:first-child:before {content: " "; color: black; font-family:Symbol, serif; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l12 {padding-left: 0pt; }
 #l12> li>*:first-child:before {content: " "; color: black; font-family:Symbol, serif; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l13 {padding-left: 0pt; }
 #l13> li>*:first-child:before {content: "o "; color: black; font-family:"Courier New", monospace; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l14 {padding-left: 0pt;counter-reset: c2 1; }
 #l14> li>*:first-child:before {counter-increment: c2; content: counter(c1, decimal)"."counter(c2, decimal)" "; color: black; font-family:"Times New Roman", serif; font-style: normal; font-weight: bold; text-decoration: none; font-size: 12pt; }
 #l14> li:first-child>*:first-child:before {counter-increment: c2 0;  }
 #l15 {padding-left: 0pt; }
 #l15> li>*:first-child:before {content: " "; color: black; font-family:Symbol, serif; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l16 {padding-left: 0pt; }
 #l16> li>*:first-child:before {content: "o "; color: black; font-family:"Courier New", monospace; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l17 {padding-left: 0pt; }
 #l17> li>*:first-child:before {content: " "; color: black; font-family:Symbol, serif; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l18 {padding-left: 0pt; }
 #l18> li>*:first-child:before {content: " "; color: black; font-family:Symbol, serif; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l19 {padding-left: 0pt; }
 #l19> li>*:first-child:before {content: "o "; color: black; font-family:"Courier New", monospace; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l20 {padding-left: 0pt; }
 #l20> li>*:first-child:before {content: " "; color: black; font-family:Symbol, serif; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l21 {padding-left: 0pt; }
 #l21> li>*:first-child:before {content: "o "; color: black; font-family:"Courier New", monospace; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l22 {padding-left: 0pt; }
 #l22> li>*:first-child:before {content: " "; color: black; font-family:Symbol, serif; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l23 {padding-left: 0pt; }
 #l23> li>*:first-child:before {content: " "; color: black; font-family:Symbol, serif; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l24 {padding-left: 0pt;counter-reset: c2 1; }
 #l24> li>*:first-child:before {counter-increment: c2; content: counter(c1, decimal)"."counter(c2, decimal)" "; color: black; font-family:"Times New Roman", serif; font-style: normal; font-weight: bold; text-decoration: none; font-size: 12pt; }
 #l24> li:first-child>*:first-child:before {counter-increment: c2 0;  }
 #l25 {padding-left: 0pt; }
 #l25> li>*:first-child:before {content: " "; color: black; font-family:Symbol, serif; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l26 {padding-left: 0pt; }
 #l26> li>*:first-child:before {content: "o "; color: black; font-family:"Courier New", monospace; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l27 {padding-left: 0pt; }
 #l27> li>*:first-child:before {content: " "; color: black; font-family:Wingdings; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l28 {padding-left: 0pt; }
 #l28> li>*:first-child:before {content: "o "; color: black; font-family:"Courier New", monospace; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l29 {padding-left: 0pt; }
 #l29> li>*:first-child:before {content: " "; color: black; font-family:Symbol, serif; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l30 {padding-left: 0pt; }
 #l30> li>*:first-child:before {content: "o "; color: black; font-family:"Courier New", monospace; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l31 {padding-left: 0pt; }
 #l31> li>*:first-child:before {content: " "; color: black; font-family:Wingdings; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l32 {padding-left: 0pt; }
 #l32> li>*:first-child:before {content: "o "; color: black; font-family:"Courier New", monospace; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l33 {padding-left: 0pt; }
 #l33> li>*:first-child:before {content: " "; color: black; font-family:Symbol, serif; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l34 {padding-left: 0pt; }
 #l34> li>*:first-child:before {content: "o "; color: black; font-family:"Courier New", monospace; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l35 {padding-left: 0pt; }
 #l35> li>*:first-child:before {content: " "; color: black; font-family:Wingdings; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l36 {padding-left: 0pt; }
 #l36> li>*:first-child:before {content: "o "; color: black; font-family:"Courier New", monospace; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l37 {padding-left: 0pt; }
 #l37> li>*:first-child:before {content: " "; color: black; font-family:Symbol, serif; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l38 {padding-left: 0pt; }
 #l38> li>*:first-child:before {content: "o "; color: black; font-family:"Courier New", monospace; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l39 {padding-left: 0pt; }
 #l39> li>*:first-child:before {content: "o "; color: black; font-family:"Courier New", monospace; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l40 {padding-left: 0pt; }
 #l40> li>*:first-child:before {content: "o "; color: black; font-family:"Courier New", monospace; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l41 {padding-left: 0pt; }
 #l41> li>*:first-child:before {content: " "; color: black; font-family:Symbol, serif; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l42 {padding-left: 0pt; }
 #l42> li>*:first-child:before {content: "o "; color: black; font-family:"Courier New", monospace; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l43 {padding-left: 0pt; }
 #l43> li>*:first-child:before {content: " "; color: black; font-family:Wingdings; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l44 {padding-left: 0pt; }
 #l44> li>*:first-child:before {content: "o "; color: black; font-family:"Courier New", monospace; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l45 {padding-left: 0pt;counter-reset: c2 1; }
 #l45> li>*:first-child:before {counter-increment: c2; content: counter(c1, decimal)"."counter(c2, decimal)" "; color: black; font-family:"Times New Roman", serif; font-style: normal; font-weight: bold; text-decoration: none; font-size: 12pt; }
 #l45> li:first-child>*:first-child:before {counter-increment: c2 0;  }
 #l46 {padding-left: 0pt; }
 #l46> li>*:first-child:before {content: " "; color: black; font-family:Symbol, serif; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l47 {padding-left: 0pt; }
 #l47> li>*:first-child:before {content: "o "; color: black; font-family:"Courier New", monospace; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l48 {padding-left: 0pt; }
 #l48> li>*:first-child:before {content: "o "; color: black; font-family:"Courier New", monospace; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l49 {padding-left: 0pt; }
 #l49> li>*:first-child:before {content: "o "; color: black; font-family:"Courier New", monospace; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l50 {padding-left: 0pt; }
 #l50> li>*:first-child:before {content: "o "; color: black; font-family:"Courier New", monospace; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l51 {padding-left: 0pt; }
 #l51> li>*:first-child:before {content: " "; color: black; font-family:Symbol, serif; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l52 {padding-left: 0pt; }
 #l52> li>*:first-child:before {content: "o "; color: black; font-family:"Courier New", monospace; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l53 {padding-left: 0pt; }
 #l53> li>*:first-child:before {content: " "; color: black; font-family:Wingdings; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l54 {padding-left: 0pt; }
 #l54> li>*:first-child:before {content: "o "; color: black; font-family:"Courier New", monospace; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l55 {padding-left: 0pt; }
 #l55> li>*:first-child:before {content: " "; color: black; font-family:Symbol, serif; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l56 {padding-left: 0pt; }
 #l56> li>*:first-child:before {content: "o "; color: black; font-family:"Courier New", monospace; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l57 {padding-left: 0pt; }
 #l57> li>*:first-child:before {content: " "; color: black; font-family:Wingdings; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l58 {padding-left: 0pt; }
 #l58> li>*:first-child:before {content: "o "; color: black; font-family:"Courier New", monospace; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l59 {padding-left: 0pt; }
 #l59> li>*:first-child:before {content: " "; color: black; font-family:Symbol, serif; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l60 {padding-left: 0pt; }
 #l60> li>*:first-child:before {content: "o "; color: black; font-family:"Courier New", monospace; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l61 {padding-left: 0pt; }
 #l61> li>*:first-child:before {content: " "; color: black; font-family:Wingdings; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l62 {padding-left: 0pt; }
 #l62> li>*:first-child:before {content: "o "; color: black; font-family:"Courier New", monospace; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l63 {padding-left: 0pt; }
 #l63> li>*:first-child:before {content: "o "; color: black; font-family:"Courier New", monospace; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l64 {padding-left: 0pt; }
 #l64> li>*:first-child:before {content: " "; color: black; font-family:Wingdings; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l65 {padding-left: 0pt; }
 #l65> li>*:first-child:before {content: " "; color: black; font-family:Symbol, serif; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l66 {padding-left: 0pt;counter-reset: c2 1; }
 #l66> li>*:first-child:before {counter-increment: c2; content: counter(c1, decimal)"."counter(c2, decimal)" "; color: black; font-family:"Times New Roman", serif; font-style: normal; font-weight: bold; text-decoration: none; font-size: 12pt; }
 #l66> li:first-child>*:first-child:before {counter-increment: c2 0;  }
 #l67 {padding-left: 0pt; }
 #l67> li>*:first-child:before {content: " "; color: black; font-family:Symbol, serif; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l68 {padding-left: 0pt; }
 #l68> li>*:first-child:before {content: "o "; color: black; font-family:"Courier New", monospace; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l69 {padding-left: 0pt; }
 #l69> li>*:first-child:before {content: "o "; color: black; font-family:"Courier New", monospace; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l70 {padding-left: 0pt;counter-reset: f1 1; }
 #l70> li>*:first-child:before {counter-increment: f1; content: counter(f1, decimal)". "; color: black; font-family:"Times New Roman", serif; font-style: normal; font-weight: normal; text-decoration: none; font-size: 12pt; }
 #l70> li:first-child>*:first-child:before {counter-increment: f1 0;  }
 #l71 {padding-left: 0pt; }
 #l71> li>*:first-child:before {content: "o "; color: black; font-family:"Courier New", monospace; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l72 {padding-left: 0pt; }
 #l72> li>*:first-child:before {content: "o "; color: black; font-family:"Courier New", monospace; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l73 {padding-left: 0pt; }
 #l73> li>*:first-child:before {content: "o "; color: black; font-family:"Courier New", monospace; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l74 {padding-left: 0pt; }
 #l74> li>*:first-child:before {content: "o "; color: black; font-family:"Courier New", monospace; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l75 {padding-left: 0pt; }
 #l75> li>*:first-child:before {content: "o "; color: black; font-family:"Courier New", monospace; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l76 {padding-left: 0pt; }
 #l76> li>*:first-child:before {content: " "; color: black; font-family:Symbol, serif; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l77 {padding-left: 0pt; }
 #l77> li>*:first-child:before {content: " "; color: black; font-family:Symbol, serif; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l78 {padding-left: 0pt; }
 #l78> li>*:first-child:before {content: " "; color: black; font-family:Symbol, serif; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l79 {padding-left: 0pt; }
 #l79> li>*:first-child:before {content: "o "; color: black; font-family:"Courier New", monospace; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l80 {padding-left: 0pt;counter-reset: c2 1; }
 #l80> li>*:first-child:before {counter-increment: c2; content: counter(c1, decimal)"."counter(c2, decimal)" "; color: black; font-family:"Times New Roman", serif; font-style: normal; font-weight: bold; text-decoration: none; font-size: 12pt; }
 #l80> li:first-child>*:first-child:before {counter-increment: c2 0;  }
 #l81 {padding-left: 0pt; }
 #l81> li>*:first-child:before {content: " "; color: black; font-family:Symbol, serif; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l82 {padding-left: 0pt; }
 #l82> li>*:first-child:before {content: "o "; color: black; font-family:"Courier New", monospace; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l83 {padding-left: 0pt; }
 #l83> li>*:first-child:before {content: " "; color: black; font-family:Symbol, serif; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l84 {padding-left: 0pt; }
 #l84> li>*:first-child:before {content: "o "; color: black; font-family:"Courier New", monospace; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l85 {padding-left: 0pt; }
 #l85> li>*:first-child:before {content: " "; color: black; font-family:Symbol, serif; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l86 {padding-left: 0pt; }
 #l86> li>*:first-child:before {content: " "; color: black; font-family:Symbol, serif; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l87 {padding-left: 0pt;counter-reset: c2 1; }
 #l87> li>*:first-child:before {counter-increment: c2; content: counter(c1, decimal)"."counter(c2, decimal)" "; color: black; font-family:"Times New Roman", serif; font-style: normal; font-weight: bold; text-decoration: none; font-size: 12pt; }
 #l87> li:first-child>*:first-child:before {counter-increment: c2 0;  }
 #l88 {padding-left: 0pt; }
 #l88> li>*:first-child:before {content: " "; color: black; font-family:Symbol, serif; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l89 {padding-left: 0pt; }
 #l89> li>*:first-child:before {content: "o "; color: black; font-family:"Courier New", monospace; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l90 {padding-left: 0pt; }
 #l90> li>*:first-child:before {content: " "; color: black; font-family:Symbol, serif; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l91 {padding-left: 0pt; }
 #l91> li>*:first-child:before {content: "o "; color: black; font-family:"Courier New", monospace; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l92 {padding-left: 0pt; }
 #l92> li>*:first-child:before {content: " "; color: black; font-family:Symbol, serif; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l93 {padding-left: 0pt; }
 #l93> li>*:first-child:before {content: "o "; color: black; font-family:"Courier New", monospace; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l94 {padding-left: 0pt; }
 #l94> li>*:first-child:before {content: " "; color: black; font-family:Symbol, serif; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l95 {padding-left: 0pt; }
 #l95> li>*:first-child:before {content: "o "; color: black; font-family:"Courier New", monospace; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l96 {padding-left: 0pt; }
 #l96> li>*:first-child:before {content: " "; color: black; font-family:Symbol, serif; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l97 {padding-left: 0pt; }
 #l97> li>*:first-child:before {content: " "; color: black; font-family:Symbol, serif; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l98 {padding-left: 0pt; }
 #l98> li>*:first-child:before {content: " "; color: black; font-family:Symbol, serif; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l99 {padding-left: 0pt;counter-reset: c2 1; }
 #l99> li>*:first-child:before {counter-increment: c2; content: counter(c1, decimal)"."counter(c2, decimal)" "; color: black; font-family:"Times New Roman", serif; font-style: normal; font-weight: bold; text-decoration: none; font-size: 12pt; }
 #l99> li:first-child>*:first-child:before {counter-increment: c2 0;  }
 #l100 {padding-left: 0pt; }
 #l100> li>*:first-child:before {content: " "; color: black; font-family:Symbol, serif; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l101 {padding-left: 0pt; }
 #l101> li>*:first-child:before {content: "o "; color: black; font-family:"Courier New", monospace; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l102 {padding-left: 0pt; }
 #l102> li>*:first-child:before {content: "o "; color: black; font-family:"Courier New", monospace; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l103 {padding-left: 0pt; }
 #l103> li>*:first-child:before {content: " "; color: black; font-family:Symbol, serif; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l104 {padding-left: 0pt; }
 #l104> li>*:first-child:before {content: "o "; color: black; font-family:"Courier New", monospace; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l105 {padding-left: 0pt; }
 #l105> li>*:first-child:before {content: "o "; color: black; font-family:"Courier New", monospace; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l106 {padding-left: 0pt; }
 #l106> li>*:first-child:before {content: "o "; color: black; font-family:"Courier New", monospace; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l107 {padding-left: 0pt; }
 #l107> li>*:first-child:before {content: " "; color: black; font-family:Symbol, serif; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l108 {padding-left: 0pt;counter-reset: c2 1; }
 #l108> li>*:first-child:before {counter-increment: c2; content: counter(c1, decimal)"."counter(c2, decimal)" "; color: black; font-family:"Times New Roman", serif; font-style: normal; font-weight: bold; text-decoration: none; font-size: 12pt; }
 #l108> li:first-child>*:first-child:before {counter-increment: c2 0;  }
 #l109 {padding-left: 0pt; }
 #l109> li>*:first-child:before {content: " "; color: black; font-family:Symbol, serif; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l110 {padding-left: 0pt; }
 #l110> li>*:first-child:before {content: "o "; color: black; font-family:"Courier New", monospace; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l111 {padding-left: 0pt; }
 #l111> li>*:first-child:before {content: "o "; color: black; font-family:"Courier New", monospace; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l112 {padding-left: 0pt; }
 #l112> li>*:first-child:before {content: " "; color: black; font-family:Symbol, serif; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l113 {padding-left: 0pt; }
 #l113> li>*:first-child:before {content: "o "; color: black; font-family:"Courier New", monospace; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l114 {padding-left: 0pt; }
 #l114> li>*:first-child:before {content: " "; color: black; font-family:Symbol, serif; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l115 {padding-left: 0pt; }
 #l115> li>*:first-child:before {content: "o "; color: black; font-family:"Courier New", monospace; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l116 {padding-left: 0pt; }
 #l116> li>*:first-child:before {content: " "; color: black; font-family:Symbol, serif; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l117 {padding-left: 0pt; }
 #l117> li>*:first-child:before {content: "o "; color: black; font-family:"Courier New", monospace; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l118 {padding-left: 0pt; }
 #l118> li>*:first-child:before {content: " "; color: black; font-family:Symbol, serif; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l119 {padding-left: 0pt; }
 #l119> li>*:first-child:before {content: "o "; color: black; font-family:"Courier New", monospace; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l120 {padding-left: 0pt;counter-reset: c2 1; }
 #l120> li>*:first-child:before {counter-increment: c2; content: counter(c1, decimal)"."counter(c2, decimal)" "; color: black; font-family:"Times New Roman", serif; font-style: normal; font-weight: bold; text-decoration: none; font-size: 12pt; }
 #l120> li:first-child>*:first-child:before {counter-increment: c2 0;  }
 #l121 {padding-left: 0pt; }
 #l121> li>*:first-child:before {content: " "; color: black; font-family:Symbol, serif; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l122 {padding-left: 0pt; }
 #l122> li>*:first-child:before {content: " "; color: black; font-family:Symbol, serif; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l123 {padding-left: 0pt; }
 #l123> li>*:first-child:before {content: "o "; color: black; font-family:"Courier New", monospace; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l124 {padding-left: 0pt; }
 #l124> li>*:first-child:before {content: " "; color: black; font-family:Symbol, serif; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l125 {padding-left: 0pt; }
 #l125> li>*:first-child:before {content: " "; color: black; font-family:Symbol, serif; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l126 {padding-left: 0pt;counter-reset: c2 1; }
 #l126> li>*:first-child:before {counter-increment: c2; content: counter(c1, decimal)"."counter(c2, decimal)" "; color: black; font-family:"Times New Roman", serif; font-style: normal; font-weight: bold; text-decoration: none; font-size: 12pt; }
 #l126> li:first-child>*:first-child:before {counter-increment: c2 0;  }
 #l127 {padding-left: 0pt; }
 #l127> li>*:first-child:before {content: " "; color: black; font-family:Symbol, serif; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l128 {padding-left: 0pt; }
 #l128> li>*:first-child:before {content: "o "; color: black; font-family:"Courier New", monospace; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l129 {padding-left: 0pt; }
 #l129> li>*:first-child:before {content: " "; color: black; font-family:Symbol, serif; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l130 {padding-left: 0pt; }
 #l130> li>*:first-child:before {content: " "; color: black; font-family:Symbol, serif; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 li {display: block; }
 #l131 {padding-left: 0pt;counter-reset: g1 1; }
 #l131> li>*:first-child:before {counter-increment: g1; content: counter(g1, upper-latin)". "; color: black; font-family:"Times New Roman", serif; font-style: normal; font-weight: bold; text-decoration: none; font-size: 12pt; }
 #l131> li:first-child>*:first-child:before {counter-increment: g1 0;  }
 #l132 {padding-left: 0pt; }
 #l132> li>*:first-child:before {content: " "; color: black; font-family:Symbol, serif; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l133 {padding-left: 0pt; }
 #l133> li>*:first-child:before {content: "o "; color: black; font-family:"Courier New", monospace; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l134 {padding-left: 0pt; }
 #l134> li>*:first-child:before {content: "o "; color: black; font-family:"Courier New", monospace; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l135 {padding-left: 0pt; }
 #l135> li>*:first-child:before {content: "o "; color: black; font-family:"Courier New", monospace; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l136 {padding-left: 0pt; }
 #l136> li>*:first-child:before {content: " "; color: black; font-family:Symbol, serif; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l137 {padding-left: 0pt; }
 #l137> li>*:first-child:before {content: "o "; color: black; font-family:"Courier New", monospace; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l138 {padding-left: 0pt; }
 #l138> li>*:first-child:before {content: "o "; color: black; font-family:"Courier New", monospace; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l139 {padding-left: 0pt; }
 #l139> li>*:first-child:before {content: "o "; color: black; font-family:"Courier New", monospace; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l140 {padding-left: 0pt; }
 #l140> li>*:first-child:before {content: " "; color: black; font-family:Symbol, serif; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l141 {padding-left: 0pt; }
 #l141> li>*:first-child:before {content: "o "; color: black; font-family:"Courier New", monospace; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l142 {padding-left: 0pt; }
 #l142> li>*:first-child:before {content: "o "; color: black; font-family:"Courier New", monospace; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l143 {padding-left: 0pt; }
 #l143> li>*:first-child:before {content: " "; color: black; font-family:Symbol, serif; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l144 {padding-left: 0pt; }
 #l144> li>*:first-child:before {content: "o "; color: black; font-family:"Courier New", monospace; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l145 {padding-left: 0pt; }
 #l145> li>*:first-child:before {content: "o "; color: black; font-family:"Courier New", monospace; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l146 {padding-left: 0pt; }
 #l146> li>*:first-child:before {content: " "; color: black; font-family:Symbol, serif; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l147 {padding-left: 0pt; }
 #l147> li>*:first-child:before {content: "o "; color: black; font-family:"Courier New", monospace; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }
 #l148 {padding-left: 0pt; }
 #l148> li>*:first-child:before {content: "o "; color: black; font-family:"Courier New", monospace; font-style: normal; font-weight: normal; text-decoration: none; font-size: 10pt; }


.form-control-feedback {
  
   pointer-events: auto;
  
}


.msk-set-color-tooltip + .tooltip > .tooltip-inner { 
  
     min-width:180px;
	 background-color:red;
}

.bg{
	width:100%;
	height:100%;
}

#loginFrom{
	opacity:1;	
}

body{
	background-color:#fff;
}
.terms{
	height: 150px;
	overflow: auto;
}

.password-container {
            position: relative;
            display: flex;
            align-items: center;
        }

        .password-container input {
            width: 100%;
            padding-right: 40px; /* Space for the icon */
        }

        .password-container .eye-icon {
            position: absolute;
            right: 10px;
            cursor: pointer;
        }

        .match-message {
            font-size: 14px;
            margin-top: 5px;
            display: none;
        }
	        /* Search icon inside the select
			.select-wrapper::before {
            content: "🔍";  Search icon 
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 16px;
            color: gray;
            pointer-events: none;  Prevent interaction 
        }	*/
			.custom-select-wrapper {
    position: relative;
    width: 100%;
    max-width: 400px;
  }

  .custom-select {
    border: 1px solid #ccc;
    padding: 10px;
    background: #fff;
    cursor: pointer;
    border-radius: 4px;
  }

  .custom-options {
    display: none;
    position: absolute;
    top: 100%;
    left: 0;
    width: 100%;
    z-index: 10;
    border: 1px solid #ccc;
    background: #fff;
    border-radius: 4px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
  }

  .custom-option {
    padding: 10px;
    cursor: pointer;
    position: relative;
  }

  .custom-option:hover {
    background: #f1f1f1;
  }

  .tooltip-box {
  position: absolute;
  left: 65%;
  top: 0;
  background: linear-gradient(90deg, rgba(255,255,255,1) 23%, rgba(228,226,28,1) 50%, rgba(28,68,99,1) 72%, rgba(28,68,99,1) 80%);
  color: #000;
  padding: 12px;
  border-radius: 6px;
  white-space: normal;
  font-size: 13px;
  opacity: 0;
  transition: opacity 0.3s ease;
  pointer-events: none;
  max-width: 280px;
  box-shadow: 0 0 10px rgba(0,0,0,0.2);
  border: 1px solid rgba(0,0,0,0.1);
}

  .custom-option:hover .tooltip-box {
    opacity: 1;
  }
  .tooltip-box h4 {
  margin: 0 0 6px 0;
  font-size: 14px;
  font-weight: bold;
  color: #1c4463; /* Strong color to contrast yellow and white */
  text-transform: uppercase;
}
</style>
<body onLoad="signup()">

	<img src="../uploads/login_background.webp" class="bg" />
	
	<!--Success! - Insert-->
  	<div class="modal fade" id="loginFrom" tabindex="-1" role="dialog" aria-labelledby="loginFrom" aria-hidden="true">
    	<div class="modal-dialog">    
        	<div class="modal-content ">
			<div class="modal-header" style="background: rgb(255,255,255);
background: -moz-linear-gradient(90deg, rgba(255,255,255,1) 23%, rgba(228,226,28,1) 50%, rgba(28,68,99,1) 72%, rgba(28,68,99,1) 80%);
background: -webkit-linear-gradient(90deg, rgba(255,255,255,1) 23%, rgba(228,226,28,1) 50%, rgba(28, 68, 99, 0.3) 72%, rgba(28,68,99,1) 80%);
background: linear-gradient(90deg, rgba(255,255,255,1) 23%, rgba(228,226,28,1) 50%, rgba(28,68,99,1) 72%, rgba(28,68,99,1) 80%);
filter: progid:DXImageTransform.Microsoft.gradient(startColorstr='#ffffff',endColorstr='#1c4463',GradientType=1);">
          		<img src="../uploads/scholr_logo.png" style="max-width: 170px;"/>
        		</div>
        		<div class="modal-body bgColorWhite">
        			<form role="form" action="../index.php" method="post" enctype="multipart/form-data">                    
                  		<div class="box-body">
                          <div class="form-group" id="divName">
                      			<label for="">First Name</label>
                      			<input type="text" class="form-control rounded-input" id="name" placeholder="Enter Name" name="name" autocomplete="off">
								  <p id="nameError" style="color: red;"></p>
                    		</div>
                            <div class="form-group" id="divSurname">
                      			<label for="">Last Name</label>
                      			<input type="text" class="form-control rounded-input" id="surname" placeholder="Enter Surname" name="surname" autocomplete="off">
								  <p id="surnameError" style="color: red;"></p>
                    		</div>
                           <div class="form-group" id="divType">
  <label>Select Account Type</label>
  <div class="custom-select-wrapper" id="customSelectWrapper">
    <div class="custom-select" id="selectedOption">Select account type</div>
    <div class="custom-options" id="optionsContainer">
      <div class="custom-option" data-value="Student">
        Student
        <div class="tooltip-box">
		<h4>TOOLTIP</h4>	
		Ideal for learners/students who want to track progress and access resources.</div>
      </div>
      <div class="custom-option" data-value="Teacher">
        Educator/Practitioner
        <div class="tooltip-box">
		<h4>TOOLTIP</h4>	
		For teachers, tutors, or facilitators creating or managing learning content.</div>
      </div>
      <div class="custom-option" data-value="Affiliator">
        Affiliator
        <div class="tooltip-box">
		<h4>TOOLTIP</h4>	
		For partners or influencers promoting the platform and earning commissions.</div>
      </div>
    </div>
    <!-- Hidden input to pass selected value in form -->
    <input type="hidden" name="account_type" id="account_type">
  </div>
</div>

							<div class="form-group select-wrapper" id="divPreference">
                      			<label for="">Search Your Preferences</label>
                      			<select class="form-control js-example-basic-multiple" name="subject_sub_category[]" multiple="multiple" style="width: 100%;" >
								<option value=""></option>
                                <?php 
								 include('../controller/config.php');
								$categories=selectAll('subject_sub_categories');
								foreach($categories as $cata){
									echo '<option value="'.$cata['id'].'">'.$cata['sub_category_name'].'</option>';
								}
								?>
                                 </select>
								 <span><p><small>Note:You can select one or many preferences.Enter the preferences so we can curate your learning experience.</small></p></span>
                    		</div>

							<div class="form-group" id="divDegreeConfirmation">
							<div class="custom-control custom-radio">
                           <input type="radio" id="customRadio1" name="customRadio" value="1"class="form-check-input" >
                            <label class="form-check-label" for="customRadio1">I have a Qualification</label>
                           </div>
                             <div class="custom-control custom-radio">
                              <input type="radio" id="customRadio2" name="customRadio" value="0" class="form-check-input">
                               <label class="form-check-label" for="customRadio2">I dont' have a Qualification</label>
                               </div>
                    		</div>
				<div  class="form-group" id="divBio">
                      			<label for="">Short Bio</label>
                      			<textarea id="biography" class='form-control' name="biography" rows="4" cols="50" maxlength="200"></textarea>
                    		</div>		
				<div class="form-group" id="divCV">
                      			<label for="">Upload your CV must include at least (Degree or TEFL,TESL etc)[PDF ONLY]</label>
                      			<input type="file" class="form-control rounded-input" id="cv_upload" name="cv_upload" autocomplete="off" accept="application/pdf"><span><small><p><strong>NB </strong>CV uploads should not exceed 1MB.</p></small></span>
								 <!-- Error message will be injected here -->
                               <h4><small id="cvError" class="text-danger" style="display: none;"></small></h4>
                    		</div>		
                            <div class="form-group" id="divAddress">
                      			<label for="">Address</label>
                      			<input type="text" class="form-control rounded-input" id="address" placeholder="Enter Address" name="address" autocomplete="off">
                    		</div>
							<div class="form-group" id="divcountry">
                      			<label for="">Select Country</label>
                      			<select type="text" class="form-control rounded-select" id="country"  name="country" autocomplete="off">
                                    <option value="">Select country</option>
									<?php	
                                                                         //include('../controller/config.php');
									$countrys=selectCountryAllASC('countries_vat');
									foreach ($countrys as $country) {
										$country_name=$country['country_name'];
										$country_code=$country['id'];
										echo '<option value="'.$country_name.'">'.$country_name.'</option>\n';
									}
									?>			
                                </select>
                    		</div>
							<div class="form-group" id="divPhone">
                      			<label for="">Phone</label>
                      			<input class="form-control rounded-input"id="phone" type="tel" name="phone">
                    		</div>
                            <div class="form-group" id="divGender">
                      			<label for="">Select Gender</label>
                      			<select type="text" class="form-control rounded-select" id="gender"  name="gender" autocomplete="off">
                                    <option value="">Select Gender</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                    <option value="Other">Other</option>
                                </select>
                    		</div>
                    		<div class="form-group" id="divEmail">
                      			<label for="">Email</label>
                      			<input type="email" class="form-control rounded-input" id="email" placeholder="name@email.com" name="email" autocomplete="off">
                    		</div>
							<div class="form-group" id="divLanguage">
                      			<label for="">Choose Prefered language</label>
								<span><p><small>Note:This language will be used for translations within the in app chat only.</small></p></span>
                      			<select type="text" class="form-control rounded-select" id="language"  name="language" autocomplete="off">
                                    <option value="">Select Language</option>
									<?php	
                                                                        // include('../controller/config.php');
									$languages=selectAll('languages');
									foreach ($languages as $language) {
										$language_name=$language['name'];
										$language_code=$language['code'];
										echo "<option value=".$language_code.">$language_name</option>\n";
									}
									?>			
                                </select>
                    		</div>
							  <!-- Date of Birth Input Field -->
  <div class="form-group" id="dob">
    <label for="dob">Date of Birth</label>
    <input class="form-control rounded-input" type="date" id="dobInput" name="dob">
  </div>

  <!-- Message to show the age -->
  <p id="ageMessage"></p>

  <!-- Guardian Details Form (hidden initially) -->
  <div id="guardianDetails" style="display:none;">
    <h3>Guardian Details</h3>

    <!-- Guardian Name -->
    <div class="form-group" id="guardianName">
      <label for="guardianNameInput">Guardian Name</label>
      <input type="text" class="form-control rounded-input" id="guardianNameInput" name="guardianName">
    </div>
    
    <!-- Guardian Surname -->
    <div class="form-group" id="guardianSurname">
      <label for="guardianSurnameInput">Guardian Surname</label>
      <input type="text" class="form-control rounded-input" id="guardianSurnameInput" name="guardianSurname">
    </div>
        <!-- Guardian adress -->
		<div class="form-group" id="guardianAddress">
      <label for="guardianAddressInput">Guardian Address</label>
      <input type="text" class="form-control rounded-input" id="guardianAddressInput" name="guardianAddress">
    </div>

    <!-- Guardian Email -->
    <div class="form-group" id="guardianEmail">
      <label for="guardianEmailInput">Guardian Email</label>
      <input type="email" class="form-control rounded-input" id="guardianEmailInput" name="guardianEmail">
    </div>

    <!-- Guardian Date of Birth -->
    <div class="form-group" id="guardianDob">
      <label for="guardianDobInput">Guardian Date of Birth</label>
      <input type="date" class="form-control rounded-input" id="guardianDobInput" name="guardianDob">
    </div>

    <!-- Guardian Phone Number -->
    <div class="form-group" id="guardianPhone">
      <label for="guardianPhoneInput">Guardian Phone Number</label>
      <input type="tel" class="form-control rounded-input" id="guardianPhoneInput" name="guardianPhone">
    </div>
<!-- Guardian Gender -->
	<div class="form-group" id="guardianGender">
                      			<label for="">Select Gender</label>
                      			<select type="text" class="form-control rounded-select" id="guardianGenderInput"  name="guardianGender" autocomplete="off">
                                    <option value="">Select Gender</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                    <option value="Other">Other</option>
                                </select>
    </div>
  </div>

 
                            <div class="form-group password-container" id="divPassword">
                      			<input type="password" class="form-control rounded-input" id="password" placeholder="Enter password" value="" name="password" autocomplete="off">
								  <span class="eye-icon" onclick="togglePassword('password', this)">👁️</span>
                    		</div>
                            <div class="form-group password-container" id="divVPassword">
                      			<input type="password" class="form-control rounded-input" id="Vpassword" placeholder="Verify password" value="" name="Vpassword" autocomplete="off">
								  <span class="eye-icon" onclick="togglePassword('Vpassword', this)">👁️</span>
                    		</div>
							<div id="matchMessage" class="match-message"></div>
                        
                  		</div><!-- /.box-body -->
                  		<div class="box-footer">
						<!--  <div class="terms">
					<h1>General terms and conditions for online and taught courses</h1>
          
		  <p class="s1" style="padding-top: 4pt;text-indent: 0pt;text-align: center;">TERMS AND CONDITIONS</p><p class="s2" style="padding-top: 23pt;padding-left: 5pt;text-indent: 0pt;text-align: justify;">Last Updated: January, 2025</p><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><p style="padding-left: 5pt;text-indent: 0pt;line-height: 150%;text-align: justify;">Welcome to Scholr! By accessing or using our platform, you agree to be bound by these Terms and Conditions. If you do not agree, please refrain from using our services. These Terms apply to all users, including but not limited to Educators, Practitioners, Students/Parents, Affiliates, and Institutions.</p><ol id="l1"><li data-list-text="1."><p class="s4" style="padding-top: 7pt;padding-left: 23pt;text-indent: -18pt;text-align: left;">Introduction</p><p style="padding-top: 17pt;padding-left: 5pt;text-indent: 0pt;line-height: 150%;text-align: justify;">Welcome to Scholr, an innovative educational platform revolutionizing the way people learn, teach, and grow. Scholr Knowledge Systems (Pty) Ltd (hereinafter referred to as &quot;Scholr&quot;, &quot;we&quot;, &quot;our&quot;, or &quot;us&quot;) operates a cutting-edge e-learning ecosystem designed to integrate education with economic empowerment, fostering opportunities for lifelong learning and financial growth.</p><p style="padding-top: 7pt;padding-left: 5pt;text-indent: 0pt;line-height: 150%;text-align: justify;">Through our proprietary &quot;Eduknowmics&quot; model, Scholr blends quality education with economic inclusion, creating a self-sustaining environment where users can acquire skills, share knowledge, and generate income. We are committed to bridging gaps in education and addressing the unique needs of global learners, particularly in underserved communities.</p><p style="padding-top: 8pt;padding-left: 5pt;text-indent: 0pt;line-height: 150%;text-align: justify;">Our platform provides a comprehensive range of services, tailored to meet the diverse needs of our user base, which includes but is not limited to:</p><ul id="l2"><li data-list-text=""><h1 style="padding-top: 8pt;padding-left: 40pt;text-indent: -17pt;text-align: justify;">Educators<span class="p">: Individuals offering courses, tutoring, or mentorship in various fields.</span></h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p></li><li data-list-text=""><h1 style="padding-left: 41pt;text-indent: -18pt;line-height: 150%;text-align: left;">Practitioners<span class="p">: Licensed professionals delivering specialized consultations in areas such as legal, mental health, and career counseling.</span></h1></li><li data-list-text=""><h1 style="padding-top: 7pt;padding-left: 41pt;text-indent: -18pt;line-height: 150%;text-align: left;">Students and Parents<span class="p">: Learners of all ages, along with their guardians, seeking accessible and quality education.</span></h1></li><li data-list-text=""><h1 style="padding-top: 8pt;padding-left: 40pt;text-indent: -17pt;text-align: left;">Affiliates<span class="p">: Partners promoting Scholr&#39;s services and earning through referrals.</span></h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p></li><li data-list-text=""><h1 style="padding-left: 41pt;text-indent: -18pt;line-height: 150%;text-align: left;">Institutions<span class="p">: Organizations leveraging Scholr’s technology and infrastructure for educational and professional development purposes.</span></h1><p style="padding-top: 3pt;padding-left: 5pt;text-indent: 0pt;text-align: justify;">Scholr offers a robust array of features and services, including:</p><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p></li><li data-list-text=""><p style="padding-left: 40pt;text-indent: -17pt;text-align: left;">Live lessons in multiple formats (1-on-1, small groups, and lectures).</p><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p></li><li data-list-text=""><p style="padding-left: 40pt;text-indent: -17pt;text-align: left;">Professional consultations through a secure booking system.</p><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p></li><li data-list-text=""><p style="padding-left: 40pt;text-indent: -17pt;text-align: left;">Pre-recorded and gamified learning modules for self-paced education.</p><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p></li><li data-list-text=""><p style="padding-left: 40pt;text-indent: -17pt;text-align: left;">Satellite campuses equipped with modern technology for reliable access.</p><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p></li><li data-list-text=""><p style="padding-left: 40pt;text-indent: -17pt;text-align: left;">Affiliate programs enabling users to earn through referrals and promotions.</p><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p></li><li data-list-text=""><p style="padding-left: 40pt;text-indent: -17pt;text-align: left;">AI-powered tools for personalized learning and performance enhancement.</p></li></ul><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><p style="padding-left: 5pt;text-indent: 0pt;line-height: 150%;text-align: justify;">These Terms and Conditions (hereinafter referred to as &quot;Terms&quot;) establish a legally binding agreement between Scholr and all users of the platform. By accessing or using Scholr, you acknowledge that you have read, understood, and agreed to comply with these Terms. If you do not agree with any of these Terms, you are prohibited from using our platform.</p><p style="padding-top: 8pt;padding-left: 5pt;text-indent: 0pt;line-height: 150%;text-align: justify;">Scholr strives to maintain a safe, inclusive, and user-friendly environment, promoting mutual respect, accountability, and integrity among all participants. These Terms govern all aspects of your interaction with the platform, outlining the rights, responsibilities, and obligations of each party involved.</p><p style="padding-top: 7pt;padding-left: 5pt;text-indent: 0pt;line-height: 150%;text-align: justify;">Please note that these Terms may be updated periodically to reflect changes in our services or applicable laws. By continuing to use Scholr, you accept and agree to the updated Terms.</p></li><li data-list-text="2."><p class="s4" style="padding-top: 8pt;padding-left: 23pt;text-indent: -18pt;text-align: left;">Definitions</p><p style="padding-top: 17pt;padding-left: 5pt;text-indent: 0pt;line-height: 150%;text-align: justify;">For the purposes of these Terms and Conditions, the following terms shall have the meanings ascribed to them:</p><ul id="l3"><li data-list-text=""><h1 style="padding-top: 8pt;padding-left: 41pt;text-indent: -18pt;line-height: 150%;text-align: justify;">Platform<span class="p">: Refers to Scholr’s digital ecosystem, including the website, mobile applications, associated software, and any other tools or services provided by Scholr Knowledge Systems (Pty) Ltd for the purpose of learning, teaching, or facilitating educational and professional engagements.</span></h1></li><li data-list-text=""><h1 style="padding-top: 8pt;padding-left: 41pt;text-indent: -18pt;line-height: 150%;text-align: justify;">Educator<span class="p">: Any individual registered on the Platform to create, offer, or deliver lessons, courses, or other educational content. Educators may include, but are not limited to,</span></h1><p style="padding-top: 3pt;padding-left: 41pt;text-indent: 0pt;line-height: 150%;text-align: justify;">certified teachers, subject matter experts, tutors, trainers, or mentors, who meet the eligibility criteria defined by Scholr.</p></li><li data-list-text=""><h1 style="padding-top: 8pt;padding-left: 41pt;text-indent: -18pt;line-height: 150%;text-align: justify;">Practitioner<span class="p">: A qualified and licensed professional offering specialized consultations, services, or advice through the Platform. Practitioners may include individuals in fields such as legal counsel, career guidance, mental health counseling, business coaching, or other professional domains.</span></h1></li><li data-list-text=""><h1 style="padding-top: 7pt;padding-left: 40pt;text-indent: -17pt;text-align: justify;">Student/Parent<span class="p">:</span></h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l4"><li data-list-text="o"><h1 style="padding-left: 77pt;text-indent: -18pt;line-height: 146%;text-align: justify;">Student<span class="p">: Any individual who accesses the Platform to engage with courses, lessons, consultations, or other learning opportunities.</span></h1></li><li data-list-text="o"><h1 style="padding-top: 8pt;padding-left: 77pt;text-indent: -18pt;line-height: 148%;text-align: justify;">Parent/Guardian<span class="p">: A legal guardian or representative responsible for managing a Student’s activities on the Platform, particularly in cases where the Student is a minor or otherwise requires parental oversight.</span></h1></li></ul></li><li data-list-text=""><h1 style="padding-top: 8pt;padding-left: 41pt;text-indent: -18pt;line-height: 150%;text-align: justify;">Affiliate<span class="p">: Any registered user of the Platform participating in Scholr’s Affiliate Program to promote the services offered by Scholr. Affiliates earn commission based on successful referrals or conversions as outlined in the Affiliate Program’s terms.</span></h1></li><li data-list-text=""><h1 style="padding-top: 8pt;padding-left: 41pt;text-indent: -18pt;line-height: 150%;text-align: justify;">Institution<span class="p">: Educational entities, training centers, corporate organizations, or other entities partnering with Scholr to utilize the Platform for their own programs, including but not limited to employee training, professional development, or student education.</span></h1></li><li data-list-text=""><h1 style="padding-top: 8pt;padding-left: 41pt;text-indent: -18pt;line-height: 150%;text-align: justify;">User<span class="p">: Collectively refers to all individuals or entities, including Educators, Practitioners, Students, Parents, Affiliates, and Institutions, who access or use the Platform in any capacity.</span></h1></li><li data-list-text=""><h1 style="padding-top: 8pt;padding-left: 41pt;text-indent: -18pt;line-height: 150%;text-align: justify;">Content<span class="p">: Includes, but is not limited to, any text, graphics, audio, video, software, documents, or other materials uploaded, shared, or otherwise made available on the Platform by any User or Scholr.</span></h1></li><li data-list-text=""><h1 style="padding-top: 8pt;padding-left: 41pt;text-indent: -18pt;line-height: 150%;text-align: justify;">Services<span class="p">: Refers to all features, functionalities, and offerings available on the Platform, including live lessons, professional consultations, pre-recorded courses, affiliate programs, and access to satellite campuses.</span></h1></li></ul></li><li data-list-text="3."><p class="s4" style="padding-top: 3pt;padding-left: 23pt;text-indent: -18pt;text-align: justify;">User Eligibility</p><p style="padding-top: 17pt;padding-left: 5pt;text-indent: 0pt;line-height: 150%;text-align: justify;">The use of the Scholr platform is subject to specific eligibility criteria to ensure compliance with applicable laws, maintain the integrity of our ecosystem, and deliver high-quality services to all users. By registering on or using the platform, you affirm that you meet the following eligibility requirements:</p><ol id="l5"><li data-list-text="3.1"><h1 style="padding-top: 8pt;padding-left: 22pt;text-indent: -17pt;text-align: justify;">Age Requirements</h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l6"><li data-list-text=""><p style="padding-left: 40pt;text-indent: -17pt;text-align: justify;">All users of the Platform must be at least <b>18 years of age </b>at the time of registration.</p><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p></li><li data-list-text=""><p style="padding-left: 40pt;text-indent: -17pt;text-align: justify;">Exceptions:</p><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l7"><li data-list-text="o"><h1 style="padding-left: 77pt;text-indent: -18pt;line-height: 147%;text-align: justify;">Students under 18 years of age <span class="p">may access the Platform only with explicit consent and supervision from a parent or legal guardian, who must create and manage the Student’s account.</span></h1></li><li data-list-text="o"><p style="padding-top: 8pt;padding-left: 77pt;text-indent: -18pt;line-height: 145%;text-align: justify;">Parents/Guardians are solely responsible for ensuring compliance with these Terms on behalf of minor Students.</p></li></ul></li></ul></li><li data-list-text="3.2"><h1 style="padding-top: 8pt;padding-left: 23pt;text-indent: -18pt;text-align: justify;">Educator and Practitioner Requirements</h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l8"><li data-list-text=""><h1 style="padding-left: 40pt;text-indent: -17pt;text-align: justify;">Educators<span class="p">:</span></h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l9"><li data-list-text="o"><p style="padding-left: 77pt;text-indent: -18pt;line-height: 148%;text-align: justify;">Must possess the necessary qualifications, certifications, or expertise to deliver lessons, courses, or tutoring sessions in their chosen fields. Examples include, but are not limited to, teaching credentials, industry certifications, or advanced degrees (e.g., TEFL, TESOL, or equivalent certifications for language educators).</p></li><li data-list-text="o"><p style="padding-top: 8pt;padding-left: 77pt;text-indent: -18pt;line-height: 146%;text-align: justify;">Educators are required to provide accurate and verifiable information during the registration and onboarding process.</p></li><li data-list-text="o"><p style="padding-top: 8pt;padding-left: 77pt;text-indent: -18pt;line-height: 145%;text-align: justify;">Scholr reserves the right to verify the credentials of Educators and suspend or terminate accounts that fail to meet our quality standards.</p></li></ul></li><li data-list-text=""><h1 style="padding-top: 8pt;padding-left: 40pt;text-indent: -17pt;text-align: justify;">Practitioners<span class="p">:</span></h1><ul id="l10"><li data-list-text="o"><p style="padding-top: 3pt;padding-left: 77pt;text-indent: -18pt;line-height: 148%;text-align: justify;">Practitioners offering specialized consultations or services (e.g., legal advice, counseling, or professional mentoring) must hold relevant licenses or certifications recognized by their local jurisdictions.</p></li><li data-list-text="o"><p style="padding-top: 8pt;padding-left: 77pt;text-indent: -18pt;line-height: 146%;text-align: justify;">Practitioners must adhere to professional and ethical standards applicable to their respective fields, ensuring compliance with all regulatory and legal requirements.</p></li></ul></li></ul></li><li data-list-text="3.3"><h1 style="padding-top: 8pt;padding-left: 23pt;text-indent: -18pt;text-align: justify;">Geographic Access</h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l11"><li data-list-text=""><p style="padding-left: 41pt;text-indent: -18pt;line-height: 150%;text-align: left;">Scholr’s platform is designed to be <b>globally accessible</b>, enabling users from all regions to participate in learning, teaching, and affiliate activities.</p></li><li data-list-text=""><p style="padding-top: 8pt;padding-left: 41pt;text-indent: -18pt;line-height: 150%;text-align: left;">Certain services, features, or content may be subject to localization to comply with local laws, cultural sensitivities, or language preferences.</p></li><li data-list-text=""><p style="padding-top: 7pt;padding-left: 41pt;text-indent: -18pt;line-height: 150%;text-align: left;">Users are responsible for ensuring that their use of the Platform does not violate any local, regional, or national laws applicable in their jurisdiction.</p></li></ul></li><li data-list-text="3.4"><h1 style="padding-top: 8pt;padding-left: 23pt;text-indent: -18pt;text-align: left;">General Compliance</h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l12"><li data-list-text=""><p style="padding-left: 40pt;text-indent: -17pt;text-align: left;">By registering for an account, you confirm that you:</p><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l13"><li data-list-text="o"><p style="padding-left: 76pt;text-indent: -17pt;text-align: left;">Are not prohibited from using the Platform under any applicable laws.</p><p style="text-indent: 0pt;text-align: left;"><br/></p></li><li data-list-text="o"><p style="padding-left: 77pt;text-indent: -18pt;line-height: 146%;text-align: justify;">Agree to provide accurate and truthful information during registration and to update your account details as necessary.</p></li><li data-list-text="o"><p style="padding-top: 8pt;padding-left: 77pt;text-indent: -18pt;line-height: 148%;text-align: justify;">Understand and accept the responsibilities and obligations associated with your role on the Platform (e.g., as an Educator, Practitioner, Student, Parent, Affiliate, or Institution).</p><p style="padding-top: 8pt;padding-left: 5pt;text-indent: 0pt;line-height: 150%;text-align: justify;">Scholr reserves the right to reject, suspend, or terminate accounts that do not meet these eligibility requirements or are found to be in violation of these Terms and Conditions.</p></li></ul></li></ul></li></ol></li><li data-list-text="4."><p class="s4" style="padding-top: 8pt;padding-left: 23pt;text-indent: -18pt;text-align: left;">Account Registration</p><p style="padding-top: 17pt;padding-left: 5pt;text-indent: 0pt;line-height: 150%;text-align: justify;">To access the services offered by Scholr, all users must register for an account on the Platform. By creating an account, you agree to the following terms and responsibilities:</p><ol id="l14"><li data-list-text="4.1"><h1 style="padding-top: 3pt;padding-left: 22pt;text-indent: -17pt;text-align: justify;">Accurate and Complete Information</h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l15"><li data-list-text=""><p style="padding-left: 41pt;text-indent: -18pt;line-height: 150%;text-align: justify;">Users are required to provide accurate, complete, and up-to-date information during the registration process, including but not limited to:</p><ul id="l16"><li data-list-text="o"><p style="padding-top: 8pt;padding-left: 76pt;text-indent: -17pt;text-align: left;">Full name</p><p style="text-indent: 0pt;text-align: left;"><br/></p></li><li data-list-text="o"><p style="padding-left: 76pt;text-indent: -17pt;text-align: left;">Valid email address</p><p style="text-indent: 0pt;text-align: left;"><br/></p></li><li data-list-text="o"><p style="padding-left: 76pt;text-indent: -17pt;text-align: left;">Contact information</p><p style="text-indent: 0pt;text-align: left;"><br/></p></li><li data-list-text="o"><p style="padding-left: 77pt;text-indent: -18pt;line-height: 146%;text-align: justify;">Any additional details relevant to the role you are registering for (e.g., certifications for Educators and Practitioners).</p></li></ul></li><li data-list-text=""><p style="padding-top: 8pt;padding-left: 41pt;text-indent: -18pt;line-height: 150%;text-align: justify;">It is your responsibility to ensure that the information associated with your account remains accurate and current. Scholr shall not be held liable for issues arising from outdated or incorrect information provided by the user.</p></li></ul></li><li data-list-text="4.2"><h1 style="padding-top: 7pt;padding-left: 22pt;text-indent: -17pt;text-align: justify;">Account Credentials</h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l17"><li data-list-text=""><p style="padding-left: 41pt;text-indent: -18pt;line-height: 151%;text-align: justify;">Each user is responsible for maintaining the confidentiality and security of their account credentials, including their username and password.</p></li><li data-list-text=""><p style="padding-top: 7pt;padding-left: 41pt;text-indent: -18pt;line-height: 150%;text-align: justify;">Sharing or disclosing your account credentials with others is strictly prohibited. Users are solely accountable for all activities conducted under their accounts.</p></li><li data-list-text=""><p style="padding-top: 7pt;padding-left: 41pt;text-indent: -18pt;line-height: 150%;text-align: justify;">If you suspect unauthorized use or a security breach involving your account, you must notify Scholr immediately at [support email address]. Scholr will take appropriate measures to investigate and resolve the issue but shall not be liable for any loss resulting from unauthorized access due to your negligence.</p></li></ul></li><li data-list-text="4.3"><h1 style="padding-top: 8pt;padding-left: 23pt;text-indent: -18pt;text-align: justify;">Restrictions on Account Use</h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l18"><li data-list-text=""><p style="padding-left: 40pt;text-indent: -17pt;text-align: left;">Users are prohibited from:</p><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l19"><li data-list-text="o"><p style="padding-left: 77pt;text-indent: -18pt;line-height: 146%;text-align: left;">Creating multiple accounts without Scholr&#39;s prior approval, except where expressly permitted (e.g., institutional accounts).</p></li><li data-list-text="o"><p style="padding-top: 8pt;padding-left: 77pt;text-indent: -18pt;line-height: 145%;text-align: left;">Registering accounts using false identities, impersonation, or fraudulent information.</p></li><li data-list-text="o"><p style="padding-top: 3pt;padding-left: 76pt;text-indent: -17pt;text-align: left;">Using accounts for purposes other than those intended by the Platform.</p><p style="text-indent: 0pt;text-align: left;"><br/></p></li></ul></li></ul></li><li data-list-text="4.4"><h1 style="padding-left: 22pt;text-indent: -17pt;text-align: justify;">Termination or Suspension of Accounts</h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l20"><li data-list-text=""><p style="padding-left: 41pt;text-indent: -18pt;line-height: 150%;text-align: justify;">Scholr reserves the right to <b>suspend or terminate accounts </b>under the following circumstances:</p><ul id="l21"><li data-list-text="o"><p style="padding-top: 8pt;padding-left: 76pt;text-indent: -17pt;text-align: left;">Provision of false, incomplete, or misleading information during registration.</p><p style="text-indent: 0pt;text-align: left;"><br/></p></li><li data-list-text="o"><p style="padding-left: 76pt;text-indent: -17pt;text-align: left;">Engagement in unauthorized, fraudulent, or illegal activities on the Platform.</p><p style="text-indent: 0pt;text-align: left;"><br/></p></li><li data-list-text="o"><p style="padding-left: 76pt;text-indent: -17pt;text-align: left;">Violation of these Terms or other applicable policies.</p><p style="text-indent: 0pt;text-align: left;"><br/></p></li></ul></li><li data-list-text=""><p style="padding-left: 41pt;text-indent: -18pt;line-height: 150%;text-align: justify;">In the event of account suspension or termination, users may lose access to the Platform and associated services without prior notice or liability.</p></li></ul></li><li data-list-text="4.5"><h1 style="padding-top: 8pt;padding-left: 23pt;text-indent: -18pt;text-align: justify;">Reinstatement of Accounts</h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l22"><li data-list-text=""><p style="padding-left: 41pt;text-indent: -18pt;line-height: 150%;text-align: justify;">Users whose accounts have been terminated or suspended may request a review by contacting Scholr support. Scholr reserves the right to reinstate accounts at its sole discretion, based on the circumstances and findings of the review.</p></li></ul></li><li data-list-text="4.6"><h1 style="padding-top: 8pt;padding-left: 22pt;text-indent: -17pt;text-align: justify;">Account Ownership</h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l23"><li data-list-text=""><p style="padding-left: 41pt;text-indent: -18pt;line-height: 150%;text-align: justify;">Accounts are non-transferable and must only be used by the registered user. Any attempt to transfer or sell accounts is strictly prohibited and will result in immediate termination.</p><p style="text-indent: 0pt;text-align: left;"><br/></p></li></ul></li></ol></li><li data-list-text="5."><p class="s4" style="padding-left: 23pt;text-indent: -18pt;text-align: justify;">Services Overview</p><p style="padding-top: 14pt;padding-left: 5pt;text-indent: 0pt;line-height: 150%;text-align: justify;">Scholr provides a versatile platform designed to cater to a wide range of users, including Educators, Practitioners, Students/Parents, Affiliates, and Institutions, each of whom benefits from tailored services and functionalities. The key services offered by Scholr are as follows:</p><ol id="l24"><li data-list-text="5.1"><h1 style="padding-top: 8pt;padding-left: 23pt;text-indent: -18pt;text-align: justify;">Educators</h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l25"><li data-list-text=""><h1 style="padding-left: 40pt;text-indent: -17pt;text-align: left;">Role and Responsibilities<span class="p">:</span></h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l26"><li data-list-text="o"><p style="padding-left: 77pt;text-indent: -18pt;line-height: 145%;text-align: left;">Educators are responsible for delivering high-quality learning experiences through live lessons, pre-recorded content, and tutoring in various formats, such as:</p><ul id="l27"><li data-list-text=""><h1 style="padding-top: 3pt;padding-left: 112pt;text-indent: -17pt;text-align: left;">1-on-1 sessions <span class="p">for personalized attention.</span></h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p></li><li data-list-text=""><h1 style="padding-left: 112pt;text-indent: -17pt;text-align: left;">Small group sessions <span class="p">to foster collaborative learning.</span></h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p></li><li data-list-text=""><h1 style="padding-left: 113pt;text-indent: -18pt;line-height: 150%;text-align: left;">Lecture-style sessions <span class="p">for larger audiences and comprehensive subject coverage.</span></h1></li></ul></li><li data-list-text="o"><p style="padding-top: 8pt;padding-left: 77pt;text-indent: -18pt;line-height: 145%;text-align: left;">Educators have access to tools for creating, managing, and promoting their courses on the Platform.</p></li></ul></li><li data-list-text=""><h1 style="padding-top: 9pt;padding-left: 40pt;text-indent: -17pt;text-align: left;">Opportunities<span class="p">:</span></h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l28"><li data-list-text="o"><p style="padding-left: 76pt;text-indent: -17pt;text-align: left;">Monetize expertise by setting competitive rates for lessons and courses.</p><p style="text-indent: 0pt;text-align: left;"><br/></p></li><li data-list-text="o"><p style="padding-left: 76pt;text-indent: -17pt;text-align: left;">Access analytics to track student progress and performance.</p><p style="text-indent: 0pt;text-align: left;"><br/></p></li><li data-list-text="o"><p style="padding-left: 76pt;text-indent: -17pt;text-align: left;">Build a professional profile and expand their reach globally.</p><p style="text-indent: 0pt;text-align: left;"><br/></p></li></ul></li></ul></li><li data-list-text="5.2"><h1 style="padding-left: 23pt;text-indent: -18pt;text-align: left;">Practitioners</h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l29"><li data-list-text=""><h1 style="padding-left: 40pt;text-indent: -17pt;text-align: left;">Role and Responsibilities<span class="p">:</span></h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l30"><li data-list-text="o"><p style="padding-left: 77pt;text-indent: -18pt;line-height: 146%;text-align: left;">Practitioners offer consultations and professional services in specialized fields such as:</p><ul id="l31"><li data-list-text=""><h1 style="padding-top: 8pt;padding-left: 112pt;text-indent: -17pt;text-align: left;">Legal advice<span class="p">, including contract reviews and legal consultations.</span></h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p></li><li data-list-text=""><h1 style="padding-left: 113pt;text-indent: -18pt;line-height: 150%;text-align: left;">Counseling services<span class="p">, including mental health support, career guidance, and life coaching.</span></h1></li><li data-list-text=""><h1 style="padding-top: 8pt;padding-left: 112pt;text-indent: -17pt;text-align: left;">Professional mentoring<span class="p">, such as business coaching and skill development.</span></h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p></li></ul></li><li data-list-text="o"><p style="padding-left: 77pt;text-indent: -18pt;line-height: 146%;text-align: left;">Practitioners can set their own rates for services and manage bookings through an integrated calendar system.</p></li></ul></li><li data-list-text=""><h1 style="padding-top: 8pt;padding-left: 40pt;text-indent: -17pt;text-align: left;">Opportunities<span class="p">:</span></h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l32"><li data-list-text="o"><p style="padding-left: 76pt;text-indent: -17pt;text-align: left;">Provide consultations through live video sessions or pre-recorded content.</p><p style="text-indent: 0pt;text-align: left;"><br/></p></li><li data-list-text="o"><p style="padding-left: 77pt;text-indent: -18pt;line-height: 145%;text-align: left;">Use the Platform’s tools for secure client communication and transaction management.</p></li><li data-list-text="o"><p style="padding-top: 3pt;padding-left: 76pt;text-indent: -17pt;text-align: left;">Earn income while building a trusted professional network.</p><p style="text-indent: 0pt;text-align: left;"><br/></p></li></ul></li></ul></li><li data-list-text="5.3"><h1 style="padding-left: 23pt;text-indent: -18pt;text-align: left;">Students and Parents</h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l33"><li data-list-text=""><h1 style="padding-left: 40pt;text-indent: -17pt;text-align: left;">Role and Access<span class="p">:</span></h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l34"><li data-list-text="o"><p style="padding-left: 76pt;text-indent: -17pt;text-align: left;">Students can access a diverse range of educational content, including:</p><p style="text-indent: 0pt;text-align: left;"><br/></p><ul id="l35"><li data-list-text=""><h1 style="padding-left: 112pt;text-indent: -17pt;text-align: left;">Academic courses <span class="p">to support school, university, or professional education.</span></h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p></li><li data-list-text=""><h1 style="padding-left: 113pt;text-indent: -18pt;line-height: 150%;text-align: left;">Skill development programs <span class="p">for practical learning, such as coding or language acquisition.</span></h1></li><li data-list-text=""><h1 style="padding-top: 7pt;padding-left: 112pt;text-indent: -17pt;text-align: left;">Homework help <span class="p">for targeted academic assistance.</span></h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p></li><li data-list-text=""><h1 style="padding-left: 112pt;text-indent: -17pt;text-align: left;">Hobbyist courses <span class="p">to explore personal interests.</span></h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p></li></ul></li><li data-list-text="o"><p style="padding-left: 77pt;text-indent: -18pt;line-height: 145%;text-align: left;">Parents/Guardians can manage accounts for minor students and oversee their learning progress.</p></li></ul></li><li data-list-text=""><h1 style="padding-top: 8pt;padding-left: 40pt;text-indent: -17pt;text-align: left;">Features<span class="p">:</span></h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l36"><li data-list-text="o"><p style="padding-left: 76pt;text-indent: -17pt;text-align: left;">Personalized dashboards for tracking learning milestones and performance.</p><p style="text-indent: 0pt;text-align: left;"><br/></p></li><li data-list-text="o"><p style="padding-left: 76pt;text-indent: -17pt;text-align: left;">Flexible scheduling and access to live and pre-recorded lessons.</p><p style="text-indent: 0pt;text-align: left;"><br/></p></li><li data-list-text="o"><p style="padding-left: 76pt;text-indent: -17pt;text-align: left;">Opportunities to earn through the Affiliate Program.</p><p style="text-indent: 0pt;text-align: left;"><br/></p></li></ul></li></ul></li><li data-list-text="5.4"><h1 style="padding-left: 22pt;text-indent: -17pt;text-align: left;">Affiliates</h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l37"><li data-list-text=""><h1 style="padding-left: 40pt;text-indent: -17pt;text-align: left;">Role and Responsibilities<span class="p">:</span></h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l38"><li data-list-text="o"><p style="padding-left: 77pt;text-indent: -18pt;line-height: 146%;text-align: left;">Affiliates promote Scholr services to their network, earning commissions based on successful referrals.</p></li><li data-list-text="o"><p style="padding-top: 8pt;padding-left: 77pt;text-indent: -18pt;line-height: 145%;text-align: left;">Activities include sharing referral codes, promoting courses and consultations, and engaging in marketing efforts.</p></li></ul></li><li data-list-text=""><h1 style="padding-top: 9pt;padding-left: 40pt;text-indent: -17pt;text-align: left;">Earning Potential<span class="p">:</span></h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l39"><li data-list-text="o"><p style="padding-left: 76pt;text-indent: -17pt;text-align: left;">Commission rates are tiered based on referral activity and conversions.</p></li><li data-list-text="o"><p style="padding-top: 3pt;padding-left: 77pt;text-indent: -18pt;line-height: 145%;text-align: left;">Affiliates have access to a personalized dashboard for tracking referrals, earnings, and performance metrics.</p></li></ul></li><li data-list-text=""><h1 style="padding-top: 9pt;padding-left: 40pt;text-indent: -17pt;text-align: left;">Guidelines<span class="p">:</span></h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l40"><li data-list-text="o"><p style="padding-left: 77pt;text-indent: -18pt;line-height: 145%;text-align: left;">Affiliates must comply with Scholr’s marketing policies, ensuring accurate and ethical promotion of services.</p></li></ul></li></ul></li><li data-list-text="5.5"><h1 style="padding-top: 8pt;padding-left: 23pt;text-indent: -18pt;text-align: justify;">Institutions</h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l41"><li data-list-text=""><h1 style="padding-left: 40pt;text-indent: -17pt;text-align: left;">Role and Collaboration<span class="p">:</span></h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l42"><li data-list-text="o"><p style="padding-left: 77pt;text-indent: -18pt;line-height: 145%;text-align: left;">Institutions, including educational entities, corporate organizations, and training centers, can partner with Scholr to leverage its infrastructure for:</p><ul id="l43"><li data-list-text=""><p style="padding-top: 8pt;padding-left: 112pt;text-indent: -17pt;text-align: left;">Employee training and professional development programs.</p><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p></li><li data-list-text=""><p style="padding-left: 113pt;text-indent: -18pt;line-height: 150%;text-align: left;">Access to <b>satellite campuses </b>equipped with high-speed internet, modern tools, and support staff.</p></li><li data-list-text=""><p style="padding-top: 7pt;padding-left: 113pt;text-indent: -18pt;line-height: 151%;text-align: left;">Deployment of tailored educational tools and resources for their stakeholders.</p></li></ul></li></ul></li><li data-list-text=""><h1 style="padding-top: 7pt;padding-left: 40pt;text-indent: -17pt;text-align: left;">Benefits<span class="p">:</span></h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l44"><li data-list-text="o"><p style="padding-left: 77pt;text-indent: -18pt;line-height: 145%;text-align: left;">Institutions gain access to Scholr’s curated content, analytics, and administrative tools to enhance training outcomes.</p></li><li data-list-text="o"><p style="padding-top: 9pt;padding-left: 77pt;text-indent: -18pt;line-height: 145%;text-align: left;">Partner organizations can use the Platform to reach a broader audience and enhance their educational or professional initiatives.</p></li></ul></li></ul></li></ol></li><li data-list-text="6."><p class="s4" style="padding-top: 8pt;padding-left: 23pt;text-indent: -18pt;text-align: justify;">Payment and Earnings</p><p style="padding-top: 18pt;padding-left: 5pt;text-indent: 0pt;line-height: 150%;text-align: justify;">Scholr offers multiple opportunities for users, including Educators, Practitioners, and Affiliates, to earn income through the Platform. This section outlines the payment structures, commission models, subscription fees, and refund policies applicable to all users.</p><ol id="l45"><li data-list-text="6.1"><h1 style="padding-top: 8pt;padding-left: 23pt;text-indent: -18pt;text-align: justify;">Educator and Practitioner Earnings</h1><ul id="l46"><li data-list-text=""><h1 style="padding-top: 3pt;padding-left: 41pt;text-indent: -18pt;line-height: 150%;text-align: justify;">Commission Structure: <span class="p">Scholr employs a tiered commission model to reward high- performing Educators and Practitioners based on their daily engagement levels. The tiers are defined as follows:</span></h1><ul id="l47"><li data-list-text="o"><h1 style="padding-top: 8pt;padding-left: 77pt;text-indent: -18pt;line-height: 146%;text-align: justify;">Tier 1: <span class="p">Scholr retains a </span>40% commission <span class="p">for users delivering </span>fewer than 5 lessons or consultations per day.</h1></li><li data-list-text="o"><h1 style="padding-top: 8pt;padding-left: 77pt;text-indent: -18pt;line-height: 145%;text-align: justify;">Tier 2: <span class="p">Scholr retains a </span>35% commission <span class="p">for users delivering </span>5 to 6 lessons or consultations per day.</h1></li><li data-list-text="o"><h1 style="padding-top: 8pt;padding-left: 77pt;text-indent: -18pt;line-height: 146%;text-align: justify;">Tier 3: <span class="p">Scholr retains a </span>30% commission <span class="p">for users delivering </span>7 to 9 lessons or consultations per day.</h1></li><li data-list-text="o"><h1 style="padding-top: 8pt;padding-left: 77pt;text-indent: -18pt;line-height: 146%;text-align: justify;">Tier 4: <span class="p">Scholr retains a </span>25% commission <span class="p">for users delivering </span>10 or more lessons or consultations per day over a period of 30 days.</h1></li><li data-list-text="o"><h1 style="padding-top: 8pt;padding-left: 77pt;text-indent: -18pt;line-height: 148%;text-align: justify;">Tier 5 (Gold Status): <span class="p">Scholr retains a </span>20% commission <span class="p">for consistent performance of </span>10 or more lessons or consultations per day over a continuous period of 6 months.</h1><p style="padding-top: 8pt;padding-left: 5pt;text-indent: 0pt;line-height: 150%;text-align: justify;">The commission rate applicable to an Educator or Practitioner is dynamically adjusted based on their performance metrics, as tracked in the user dashboard.</p></li></ul></li><li data-list-text=""><h1 style="padding-top: 7pt;padding-left: 40pt;text-indent: -17pt;text-align: justify;">Independent Contractor Status:</h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l48"><li data-list-text="o"><p style="padding-left: 77pt;text-indent: -18pt;line-height: 145%;text-align: justify;">Educators and Practitioners are classified as <b>independent contractors </b>and are not employees, agents, or representatives of Scholr.</p></li><li data-list-text="o"><p style="padding-top: 8pt;padding-left: 77pt;text-indent: -18pt;line-height: 148%;text-align: justify;">As independent contractors, they are solely responsible for determining the methods, timing, and delivery of their services in compliance with these Terms and any applicable laws.</p></li><li data-list-text="o"><p style="padding-top: 8pt;padding-left: 77pt;text-indent: -18pt;line-height: 148%;text-align: justify;">Scholr does not provide benefits such as health insurance, retirement plans, unemployment insurance, or any other employment-related benefits to Educators or Practitioners.</p></li></ul></li><li data-list-text=""><h1 style="padding-top: 8pt;padding-left: 40pt;text-indent: -17pt;text-align: justify;">Tax Responsibilities:</h1><ul id="l49"><li data-list-text="o"><p style="padding-top: 3pt;padding-left: 77pt;text-indent: -18pt;line-height: 148%;text-align: justify;">Educators and Practitioners are solely responsible for reporting and paying all applicable taxes, fees, and other liabilities arising from their earnings through Scholr in their individual and respective countries.</p></li><li data-list-text="o"><p style="padding-top: 8pt;padding-left: 77pt;text-indent: -18pt;line-height: 148%;text-align: justify;">Scholr does not withhold taxes on behalf of Educators or Practitioners. Users should consult with tax professionals to ensure compliance with their local tax laws and requirements.</p></li></ul></li><li data-list-text=""><h1 style="padding-top: 8pt;padding-left: 40pt;text-indent: -17pt;text-align: justify;">Payout Process:</h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l50"><li data-list-text="o"><p style="padding-left: 76pt;text-indent: -17pt;text-align: left;">Payment cycles occur <b>twice a month</b>: on the <b>15th </b>and the <b>last day of each month.</b></p><p style="text-indent: 0pt;text-align: left;"><br/></p></li><li data-list-text="o"><p style="padding-left: 77pt;text-indent: -18pt;line-height: 145%;text-align: justify;">Earnings accrued between the 1st and 15th will be paid on the 15th. Earnings accrued between the 16th and the end of the month will be paid on the last day.</p></li><li data-list-text="o"><p style="padding-top: 8pt;padding-left: 77pt;text-indent: -18pt;line-height: 148%;text-align: justify;">Payments are processed via Scholr&#39;s integrated payment gateway. Users must provide accurate payment details and ensure they meet any eligibility requirements for receiving payments under their local regulations.</p></li></ul></li></ul></li><li data-list-text="6.2"><h1 style="padding-top: 8pt;padding-left: 22pt;text-indent: -17pt;text-align: justify;">Affiliate Earnings</h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l51"><li data-list-text=""><h1 style="padding-left: 40pt;text-indent: -17pt;text-align: justify;">Referral Commissions<span class="p">:</span></h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l52"><li data-list-text="o"><p style="padding-left: 77pt;text-indent: -18pt;line-height: 145%;text-align: justify;">Affiliates earn a <b>commission </b>based on the tiered referral system. Commission rates increase with the number of successful referrals, as outlined below:</p><ul id="l53"><li data-list-text=""><h1 style="padding-top: 8pt;padding-left: 112pt;text-indent: -17pt;text-align: left;">Tier 1<span class="p">: Initial 10 referrals – standard commission rate.</span></h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p></li><li data-list-text=""><h1 style="padding-left: 112pt;text-indent: -17pt;text-align: left;">Tier 4<span class="p">: 100+ referrals – maximum commission rate.</span></h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p></li></ul></li><li data-list-text="o"><p style="padding-left: 77pt;text-indent: -18pt;line-height: 146%;text-align: justify;">The exact percentage earned at each tier is displayed transparently in the affiliate dashboard.</p></li></ul></li><li data-list-text=""><h1 style="padding-top: 8pt;padding-left: 40pt;text-indent: -17pt;text-align: justify;">Earnings Tracking<span class="p">:</span></h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l54"><li data-list-text="o"><p style="padding-left: 77pt;text-indent: -18pt;line-height: 146%;text-align: justify;">Affiliates can monitor their performance, earnings, and referral activity in real-time through their personalized dashboard.</p></li><li data-list-text="o"><p style="padding-top: 8pt;padding-left: 77pt;text-indent: -18pt;line-height: 145%;text-align: justify;">Scholr reserves the right to withhold or revoke commissions for referrals obtained through fraudulent or unethical practices.</p></li></ul></li></ul></li><li data-list-text="6.3"><h1 style="padding-top: 3pt;padding-left: 23pt;text-indent: -18pt;text-align: left;">Subscription Services</h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l55"><li data-list-text=""><h1 style="padding-left: 40pt;text-indent: -17pt;text-align: left;">Fee-Based Services<span class="p">:</span></h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l56"><li data-list-text="o"><p style="padding-left: 77pt;text-indent: -18pt;line-height: 146%;text-align: left;">Users may be required to pay subscription fees for access to the following premium features:</p><ul id="l57"><li data-list-text=""><h1 style="padding-top: 8pt;padding-left: 113pt;text-indent: -18pt;line-height: 150%;text-align: left;">AI Assistants<span class="p">: Tools designed for personalized scheduling, content creation, and learning recommendations.</span></h1></li><li data-list-text=""><h1 style="padding-top: 8pt;padding-left: 113pt;text-indent: -18pt;line-height: 150%;text-align: left;">Premium  Courses<span class="p">:  Advanced  learning  materials  and  exclusive masterclasses.</span></h1></li><li data-list-text=""><h1 style="padding-top: 7pt;padding-left: 113pt;text-indent: -18pt;line-height: 150%;text-align: left;">Satellite Campuses<span class="p">: Usage fees for on-site facilities equipped with high- speed internet and modern tools.</span></h1></li></ul></li></ul></li><li data-list-text=""><h1 style="padding-top: 8pt;padding-left: 40pt;text-indent: -17pt;text-align: left;">Subscription Billing<span class="p">:</span></h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l58"><li data-list-text="o"><p style="padding-left: 77pt;text-indent: -18pt;line-height: 145%;text-align: left;">Fees for subscription services are billed monthly, quarterly, or annually, depending on the user’s selected plan.</p></li><li data-list-text="o"><p style="padding-top: 9pt;padding-left: 77pt;text-indent: -18pt;line-height: 145%;text-align: left;">Users are responsible for ensuring timely payment to maintain uninterrupted access to these features.</p></li></ul></li></ul></li><li data-list-text="6.4"><h1 style="padding-top: 8pt;padding-left: 23pt;text-indent: -18pt;text-align: left;">Refunds</h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l59"><li data-list-text=""><h1 style="padding-left: 40pt;text-indent: -17pt;text-align: left;">Refund Eligibility<span class="p">:</span></h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l60"><li data-list-text="o"><p style="padding-left: 77pt;text-indent: -18pt;line-height: 145%;text-align: left;">Refunds are available for certain purchases, including lessons, consultations, and subscriptions, subject to the following conditions:</p><ul id="l61"><li data-list-text=""><p style="padding-top: 8pt;padding-left: 113pt;text-indent: -18pt;line-height: 151%;text-align: left;">Refund requests must be submitted within <b>seven (7) days </b>of the transaction date.</p></li><li data-list-text=""><p style="padding-top: 7pt;padding-left: 113pt;text-indent: -18pt;line-height: 150%;text-align: left;">Requests must include valid reasons for seeking a refund, such as service non-delivery or technical issues.</p></li></ul></li></ul></li><li data-list-text=""><h1 style="padding-top: 7pt;padding-left: 40pt;text-indent: -17pt;text-align: left;">Review Process<span class="p">:</span></h1><ul id="l62"><li data-list-text="o"><p style="padding-top: 3pt;padding-left: 77pt;text-indent: -18pt;line-height: 145%;text-align: left;">Refund requests will undergo a thorough review by Scholr’s support team to verify the claim’s validity.</p></li><li data-list-text="o"><p style="padding-top: 9pt;padding-left: 77pt;text-indent: -18pt;line-height: 145%;text-align: left;">Approved refunds will be processed within <b>14 business days </b>and credited to the original payment method.</p></li></ul></li><li data-list-text=""><h1 style="padding-top: 8pt;padding-left: 40pt;text-indent: -17pt;text-align: left;">Exclusions<span class="p">:</span></h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l63"><li data-list-text="o"><p style="padding-left: 76pt;text-indent: -17pt;text-align: left;">Refunds are not applicable for:</p><p style="text-indent: 0pt;text-align: left;"><br/></p><ul id="l64"><li data-list-text=""><p style="padding-left: 112pt;text-indent: -17pt;text-align: left;">Lessons or consultations already delivered or attended.</p><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p></li><li data-list-text=""><p style="padding-left: 113pt;text-indent: -18pt;line-height: 150%;text-align: left;">Subscription fees for partially used billing cycles unless explicitly stated otherwise.</p></li></ul></li></ul></li></ul></li><li data-list-text="6.5"><h1 style="padding-top: 7pt;padding-left: 23pt;text-indent: -18pt;text-align: justify;">General Terms for Payments</h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l65"><li data-list-text=""><p style="padding-left: 41pt;text-indent: -18pt;line-height: 150%;text-align: justify;">All payments made through the Platform are processed securely via integrated payment gateways. Scholr supports multi-currency transactions, with conversion rates displayed at the time of payment.</p></li><li data-list-text=""><p style="padding-top: 8pt;padding-left: 41pt;text-indent: -18pt;line-height: 150%;text-align: justify;">Users are responsible for any transaction fees, currency conversion charges, or local taxes applicable to their payments or earnings.</p></li><li data-list-text=""><p style="padding-top: 7pt;padding-left: 41pt;text-indent: -18pt;line-height: 150%;text-align: justify;">Scholr reserves the right to adjust commission rates, subscription fees, or refund policies with prior notice to users.</p></li></ul></li></ol></li><li data-list-text="7."><p class="s4" style="padding-top: 8pt;padding-left: 23pt;text-indent: -18pt;text-align: justify;">User Conduct</p><p style="padding-top: 17pt;padding-left: 5pt;text-indent: 0pt;line-height: 150%;text-align: justify;">To maintain a safe, respectful, and productive environment, all users of Scholr are expected to adhere to the following standards of behavior. By using the Platform, you agree to comply with these guidelines, which are essential for fostering trust and professionalism within the Scholr community.</p><ol id="l66"><li data-list-text="7.1"><h1 style="padding-top: 8pt;padding-left: 22pt;text-indent: -17pt;text-align: justify;">Acceptable Use</h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l67"><li data-list-text=""><h1 style="padding-left: 40pt;text-indent: -17pt;text-align: left;">Purpose-Driven Use<span class="p">:</span></h1><ul id="l68"><li data-list-text="o"><p style="padding-top: 3pt;padding-left: 77pt;text-indent: -18pt;line-height: 145%;text-align: left;">Users agree to use the Platform solely for its intended purposes, including educational, professional, and collaborative activities as defined in these Terms.</p></li><li data-list-text="o"><p style="padding-top: 9pt;padding-left: 77pt;text-indent: -18pt;line-height: 145%;text-align: left;">Content shared, uploaded, or communicated through the Platform must align with Scholr’s values and mission of learning and economic empowerment.</p></li></ul></li><li data-list-text=""><h1 style="padding-top: 8pt;padding-left: 40pt;text-indent: -17pt;text-align: left;">Respectful Interaction<span class="p">:</span></h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l69"><li data-list-text="o"><p style="padding-left: 77pt;text-indent: -18pt;line-height: 146%;text-align: left;">Users must engage with others respectfully, fostering a supportive and inclusive community.</p></li><li data-list-text="o"><p style="padding-top: 8pt;padding-left: 77pt;text-indent: -18pt;line-height: 146%;text-align: left;">Discriminatory, abusive, or offensive behavior, whether directed at individuals or groups, is strictly prohibited.</p></li></ul></li></ul></li><li data-list-text="7.2"><h1 style="padding-top: 8pt;padding-left: 23pt;text-indent: -18pt;text-align: left;">Prohibited Activities</h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><p style="padding-left: 5pt;text-indent: 0pt;line-height: 150%;text-align: justify;">The following activities are strictly prohibited on the Platform. Scholr reserves the right to investigate and take appropriate action, including account suspension or termination, against users found engaging in such activities:</p><ol id="l70"><li data-list-text="1."><h1 style="padding-top: 8pt;padding-left: 40pt;text-indent: -17pt;text-align: justify;">Misleading or Harmful Content<span class="p">:</span></h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l71"><li data-list-text="o"><p style="padding-left: 77pt;text-indent: -18pt;line-height: 146%;text-align: left;">Sharing false, misleading, or harmful information, including but not limited to fraudulent claims, defamatory content, or spam.</p></li></ul></li><li data-list-text="2."><h1 style="padding-top: 8pt;padding-left: 40pt;text-indent: -17pt;text-align: justify;">Exploitation and Fraud<span class="p">:</span></h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l72"><li data-list-text="o"><p style="padding-left: 76pt;text-indent: -17pt;text-align: left;">Exploiting other users for personal or financial gain.</p><p style="text-indent: 0pt;text-align: left;"><br/></p></li><li data-list-text="o"><p style="padding-left: 77pt;text-indent: -18pt;line-height: 146%;text-align: left;">Engaging  in  fraudulent  transactions,  misrepresenting  qualifications,  or impersonating another individual or entity.</p></li></ul></li><li data-list-text="3."><h1 style="padding-top: 8pt;padding-left: 40pt;text-indent: -17pt;text-align: justify;">Intellectual Property Violations<span class="p">:</span></h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l73"><li data-list-text="o"><p style="padding-left: 77pt;text-indent: -18pt;line-height: 145%;text-align: left;">Uploading, sharing, or distributing content that infringes on the intellectual property rights of Scholr, other users, or third parties.</p></li><li data-list-text="o"><p style="padding-top: 8pt;padding-left: 76pt;text-indent: -17pt;text-align: left;">Unauthorized use of copyrighted materials, trademarks, or proprietary content.</p><p style="text-indent: 0pt;text-align: left;"><br/></p></li></ul></li><li data-list-text="4."><h1 style="padding-left: 40pt;text-indent: -17pt;text-align: justify;">Unauthorized Access<span class="p">:</span></h1><ul id="l74"><li data-list-text="o"><p style="padding-top: 3pt;padding-left: 76pt;text-indent: -17pt;text-align: left;">Attempting to access accounts, data, or systems without proper authorization.</p><p style="text-indent: 0pt;text-align: left;"><br/></p></li><li data-list-text="o"><p style="padding-left: 77pt;text-indent: -18pt;line-height: 146%;text-align: left;">Engaging in activities that compromise the security, integrity, or functionality of the Platform.</p></li></ul></li><li data-list-text="5."><h1 style="padding-top: 8pt;padding-left: 40pt;text-indent: -17pt;text-align: left;">Harmful Conduct<span class="p">:</span></h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l75"><li data-list-text="o"><p style="padding-left: 77pt;text-indent: -18pt;line-height: 145%;text-align: left;">Uploading malicious code, viruses, or other harmful software that disrupts or damages the Platform or user devices.</p></li><li data-list-text="o"><p style="padding-top: 9pt;padding-left: 77pt;text-indent: -18pt;line-height: 146%;text-align: left;">Conducting or facilitating illegal activities, including but not limited to money laundering, phishing, or harassment.</p></li></ul></li></ol></li><li data-list-text="7.3"><h1 style="padding-top: 8pt;padding-left: 23pt;text-indent: -18pt;text-align: left;">Responsibility for Content</h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l76"><li data-list-text=""><p style="padding-left: 41pt;text-indent: -18pt;line-height: 150%;text-align: left;">Users are solely responsible for the content they upload, share, or transmit through the Platform.</p></li><li data-list-text=""><p style="padding-top: 8pt;padding-left: 41pt;text-indent: -18pt;line-height: 150%;text-align: left;">Scholr reserves the right to monitor, review, and remove content that violates these Terms, at its sole discretion.</p></li></ul></li><li data-list-text="7.4"><h1 style="padding-top: 8pt;padding-left: 23pt;text-indent: -18pt;text-align: left;">Reporting Violations</h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l77"><li data-list-text=""><p style="padding-left: 41pt;text-indent: -18pt;line-height: 150%;text-align: left;">Users are encouraged to report any violations of these Terms, suspicious activities, or harmful content to Scholr’s support team at <b>[support email address]</b>.</p></li><li data-list-text=""><p style="padding-top: 7pt;padding-left: 41pt;text-indent: -18pt;line-height: 150%;text-align: left;">Scholr will review all reports and take necessary action while maintaining confidentiality and fairness.</p></li></ul></li><li data-list-text="7.5"><h1 style="padding-top: 8pt;padding-left: 23pt;text-indent: -18pt;text-align: left;">Consequences for Misconduct</h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l78"><li data-list-text=""><p style="padding-left: 40pt;text-indent: -17pt;text-align: left;">Users found in violation of these Terms may face the following consequences:</p><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l79"><li data-list-text="o"><h1 style="padding-left: 76pt;text-indent: -17pt;text-align: left;">Content Removal<span class="p">: Immediate removal of any offending content.</span></h1><p style="text-indent: 0pt;text-align: left;"><br/></p></li><li data-list-text="o"><h1 style="padding-left: 77pt;text-indent: -18pt;line-height: 145%;text-align: left;">Account Suspension or Termination<span class="p">: Temporary or permanent suspension of user access.</span></h1></li><li data-list-text="o"><h1 style="padding-top: 8pt;padding-left: 77pt;text-indent: -18pt;line-height: 146%;text-align: left;">Legal Action<span class="p">: Reporting of illegal activities to relevant authorities and pursuing legal remedies as applicable.</span></h1></li></ul></li></ul></li></ol></li><li data-list-text="8."><p class="s4" style="padding-top: 3pt;padding-left: 23pt;text-indent: -18pt;text-align: justify;">Platform Rights</p><p style="padding-top: 17pt;padding-left: 5pt;text-indent: 0pt;line-height: 150%;text-align: justify;">Scholr Knowledge Systems (Pty) Ltd retains ownership and control over all aspects of the Platform and reserves certain rights to ensure the efficient operation, continuous improvement, and legal protection of the Platform and its associated services.</p><ol id="l80"><li data-list-text="8.1"><h1 style="padding-top: 8pt;padding-left: 23pt;text-indent: -18pt;text-align: justify;">Ownership</h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l81"><li data-list-text=""><p style="padding-left: 41pt;text-indent: -18pt;line-height: 150%;text-align: justify;">Scholr exclusively owns all intellectual property associated with the Platform, including but not limited to:</p><ul id="l82"><li data-list-text="o"><p style="padding-top: 7pt;padding-left: 76pt;text-indent: -17pt;text-align: left;">Software, design, and functionality of the website and applications.</p><p style="text-indent: 0pt;text-align: left;"><br/></p></li><li data-list-text="o"><p style="padding-left: 77pt;text-indent: -18pt;line-height: 145%;text-align: left;">Content created or commissioned by Scholr, including graphics, branding, trademarks, and logos.</p></li><li data-list-text="o"><p style="padding-top: 8pt;padding-left: 76pt;text-indent: -17pt;text-align: left;">Proprietary algorithms, tools, and AI-powered features integrated into the Platform.</p><p style="text-indent: 0pt;text-align: left;"><br/></p></li></ul></li><li data-list-text=""><p style="padding-left: 41pt;text-indent: -18pt;line-height: 150%;text-align: justify;">Users are granted a limited, non-exclusive, non-transferable license to access and use the Platform for its intended purposes. This license does not grant ownership rights or permissions to modify, distribute, or exploit any aspect of the Platform.</p></li></ul></li><li data-list-text="8.2"><h1 style="padding-top: 8pt;padding-left: 23pt;text-indent: -18pt;text-align: justify;">Service Modifications</h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l83"><li data-list-text=""><p style="padding-left: 41pt;text-indent: -18pt;line-height: 150%;text-align: justify;">Scholr reserves the right to modify, update, suspend, or discontinue any part of the Platform or its services at any time. While Scholr will endeavor to provide prior notice for significant changes, this may not always be feasible.</p></li><li data-list-text=""><p style="padding-top: 8pt;padding-left: 40pt;text-indent: -17pt;text-align: justify;">Examples of modifications include:</p><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l84"><li data-list-text="o"><p style="padding-left: 76pt;text-indent: -17pt;text-align: left;">Introducing new features or removing outdated ones.</p><p style="text-indent: 0pt;text-align: left;"><br/></p></li><li data-list-text="o"><p style="padding-left: 76pt;text-indent: -17pt;text-align: left;">Adjusting pricing structures for subscriptions or services.</p><p style="text-indent: 0pt;text-align: left;"><br/></p></li><li data-list-text="o"><p style="padding-left: 77pt;text-indent: -18pt;line-height: 146%;text-align: left;">Revising the Terms and Conditions to reflect legal, regulatory, or operational changes.</p></li></ul></li></ul></li><li data-list-text="8.3"><h1 style="padding-top: 8pt;padding-left: 23pt;text-indent: -18pt;text-align: left;">Content Removal and Restrictions</h1><ul id="l85"><li data-list-text=""><p style="padding-top: 3pt;padding-left: 41pt;text-indent: -18pt;line-height: 150%;text-align: left;">Scholr reserves the right to remove any user-generated content that violates these Terms or is deemed inappropriate, harmful, or illegal.</p></li><li data-list-text=""><p style="padding-top: 8pt;padding-left: 41pt;text-indent: -18pt;line-height: 150%;text-align: left;">Scholr may restrict access to certain features, tools, or content based on user roles, geographic location, or compliance requirements.</p></li></ul></li><li data-list-text="8.4"><h1 style="padding-top: 7pt;padding-left: 22pt;text-indent: -17pt;text-align: left;">Termination of Services</h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l86"><li data-list-text=""><p style="padding-left: 41pt;text-indent: -18pt;line-height: 150%;text-align: left;">Scholr may terminate access to the Platform for any user found to be in breach of these Terms or engaging in activities detrimental to the Platform or its community.</p></li></ul></li></ol></li><li data-list-text="9."><p class="s4" style="padding-top: 8pt;padding-left: 23pt;text-indent: -18pt;text-align: left;">Privacy and Data Use</p><p style="padding-top: 17pt;padding-left: 5pt;text-indent: 0pt;line-height: 150%;text-align: justify;">Scholr is committed to protecting the privacy and personal data of its users. The collection, storage, and use of data are governed by South African data protection laws and the General Data Protection Regulation (GDPR) for global users, ensuring compliance with international standards.</p><ol id="l87"><li data-list-text="9.1"><h1 style="padding-top: 8pt;padding-left: 23pt;text-indent: -18pt;text-align: justify;">Data Collection</h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l88"><li data-list-text=""><p style="padding-left: 41pt;text-indent: -18pt;line-height: 150%;text-align: left;">Scholr collects personal information during account registration, service usage, and user interactions. This may include:</p><ul id="l89"><li data-list-text="o"><p style="padding-top: 7pt;padding-left: 76pt;text-indent: -17pt;text-align: left;">Contact details (e.g., name, email, phone number).</p><p style="text-indent: 0pt;text-align: left;"><br/></p></li><li data-list-text="o"><p style="padding-left: 76pt;text-indent: -17pt;text-align: left;">Payment information for subscriptions or services.</p><p style="text-indent: 0pt;text-align: left;"><br/></p></li><li data-list-text="o"><p style="padding-left: 76pt;text-indent: -17pt;text-align: left;">Activity data, such as course progress, consultations, or referrals.</p><p style="text-indent: 0pt;text-align: left;"><br/></p></li><li data-list-text="o"><p style="padding-left: 76pt;text-indent: -17pt;text-align: left;">Technical data, including device information and IP addresses.</p><p style="text-indent: 0pt;text-align: left;"><br/></p></li></ul></li></ul></li><li data-list-text="9.2"><h1 style="padding-left: 23pt;text-indent: -18pt;text-align: justify;">Data Usage</h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l90"><li data-list-text=""><p style="padding-left: 40pt;text-indent: -17pt;text-align: left;">User data is used to:</p><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l91"><li data-list-text="o"><p style="padding-left: 77pt;text-indent: -18pt;line-height: 146%;text-align: left;">Enhance the Platform’s personalization features, ensuring a tailored experience for each user.</p></li><li data-list-text="o"><p style="padding-top: 8pt;padding-left: 76pt;text-indent: -17pt;text-align: left;">Monitor and improve performance, functionality, and user engagement.</p><p style="text-indent: 0pt;text-align: left;"><br/></p></li><li data-list-text="o"><p style="padding-left: 76pt;text-indent: -17pt;text-align: left;">Provide customer support and resolve issues.</p></li><li data-list-text="o"><p style="padding-top: 3pt;padding-left: 76pt;text-indent: -17pt;text-align: left;">Analyze trends and usage patterns to inform future development.</p><p style="text-indent: 0pt;text-align: left;"><br/></p></li></ul></li></ul></li><li data-list-text="9.3"><h1 style="padding-left: 23pt;text-indent: -18pt;text-align: left;">Data Sharing</h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l92"><li data-list-text=""><p style="padding-left: 40pt;text-indent: -17pt;text-align: left;">Scholr does not sell user data to third parties. Data may be shared only:</p><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l93"><li data-list-text="o"><p style="padding-left: 77pt;text-indent: -18pt;line-height: 146%;text-align: left;">With trusted service providers for the purpose of processing payments, maintaining Platform security, or enhancing functionality.</p></li><li data-list-text="o"><p style="padding-top: 8pt;padding-left: 76pt;text-indent: -17pt;text-align: left;">When required by law or in response to valid legal requests.</p><p style="text-indent: 0pt;text-align: left;"><br/></p></li></ul></li></ul></li><li data-list-text="9.4"><h1 style="padding-left: 23pt;text-indent: -18pt;text-align: left;">User Rights</h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l94"><li data-list-text=""><p style="padding-left: 40pt;text-indent: -17pt;text-align: left;">Users have the following rights concerning their personal data:</p><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l95"><li data-list-text="o"><h1 style="padding-left: 76pt;text-indent: -17pt;text-align: left;">Access and Portability<span class="p">: Request access to the personal data stored by Scholr.</span></h1><p style="text-indent: 0pt;text-align: left;"><br/></p></li><li data-list-text="o"><h1 style="padding-left: 76pt;text-indent: -17pt;text-align: left;">Correction<span class="p">: Update or correct inaccurate or outdated information.</span></h1><p style="text-indent: 0pt;text-align: left;"><br/></p></li><li data-list-text="o"><h1 style="padding-left: 77pt;text-indent: -18pt;line-height: 145%;text-align: left;">Deletion<span class="p">: Request deletion of personal data, subject to limitations (e.g., legal or financial record-keeping requirements).</span></h1></li><li data-list-text="o"><h1 style="padding-top: 8pt;padding-left: 77pt;text-indent: -18pt;line-height: 146%;text-align: left;">Objection<span class="p">: Object to the processing of data for specific purposes, such as marketing.</span></h1></li></ul></li></ul></li><li data-list-text="9.5"><h1 style="padding-top: 8pt;padding-left: 23pt;text-indent: -18pt;text-align: left;">Data Security</h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l96"><li data-list-text=""><p style="padding-left: 41pt;text-indent: -18pt;line-height: 150%;text-align: justify;">Scholr implements industry-standard encryption, access controls, and security protocols to protect user data from unauthorized access, loss, or breaches.</p></li></ul></li><li data-list-text="9.6"><h1 style="padding-top: 8pt;padding-left: 23pt;text-indent: -18pt;text-align: left;">Cookies and Tracking</h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l97"><li data-list-text=""><p style="padding-left: 41pt;text-indent: -18pt;line-height: 150%;text-align: justify;">Scholr uses cookies and similar technologies to improve user experience, track session activity, and collect anonymous usage data. Users can manage cookie preferences via their browser settings.</p></li></ul></li><li data-list-text="9.7"><h1 style="padding-top: 8pt;padding-left: 23pt;text-indent: -18pt;text-align: justify;">Policy Updates</h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l98"><li data-list-text=""><p style="padding-left: 41pt;text-indent: -18pt;line-height: 150%;text-align: justify;">Scholr may update its privacy practices to comply with changing regulations or introduce new features. Users will be notified of significant changes, and continued use of the Platform implies acceptance of the updated policies.</p></li></ul></li></ol></li><li data-list-text="10."><p class="s4" style="padding-top: 3pt;padding-left: 33pt;text-indent: -28pt;text-align: left;">Termination</p><p style="padding-top: 17pt;padding-left: 5pt;text-indent: 0pt;line-height: 150%;text-align: left;">Scholr reserves the right to terminate or suspend user accounts under specific circumstances to maintain the integrity, security, and lawful operation of the Platform.</p><ol id="l99"><li data-list-text="10.1"><h1 style="padding-top: 8pt;padding-left: 29pt;text-indent: -24pt;text-align: left;">Grounds for Termination</h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><p style="padding-left: 5pt;text-indent: 0pt;line-height: 150%;text-align: left;">Scholr may terminate or suspend your account immediately, with or without prior notice, for the following reasons:</p><ul id="l100"><li data-list-text=""><h1 style="padding-top: 8pt;padding-left: 40pt;text-indent: -17pt;text-align: left;">Violations of These Terms<span class="p">:</span></h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l101"><li data-list-text="o"><p style="padding-left: 76pt;text-indent: -17pt;text-align: left;">Breach of any clause outlined in these Terms and Conditions.</p><p style="text-indent: 0pt;text-align: left;"><br/></p></li><li data-list-text="o"><p style="padding-left: 76pt;text-indent: -17pt;text-align: left;">Repeated failure to comply with community standards or acceptable use policies.</p><p style="text-indent: 0pt;text-align: left;"><br/></p></li></ul></li><li data-list-text=""><h1 style="padding-left: 40pt;text-indent: -17pt;text-align: left;">Engagement in Unlawful Activities<span class="p">:</span></h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l102"><li data-list-text="o"><p style="padding-left: 77pt;text-indent: -18pt;line-height: 146%;text-align: left;">Using the Platform to facilitate, promote, or engage in fraudulent, illegal, or harmful activities.</p></li><li data-list-text="o"><p style="padding-top: 8pt;padding-left: 77pt;text-indent: -18pt;line-height: 146%;text-align: left;">Misuse of the Platform for unauthorized purposes, such as hacking, phishing, or infringing on intellectual property rights.</p></li></ul></li></ul></li><li data-list-text="10.2"><h1 style="padding-top: 8pt;padding-left: 29pt;text-indent: -24pt;text-align: left;">Effects of Termination</h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l103"><li data-list-text=""><p style="padding-left: 40pt;text-indent: -17pt;text-align: left;">Upon termination:</p><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l104"><li data-list-text="o"><p style="padding-left: 77pt;text-indent: -18pt;line-height: 146%;text-align: left;">Users will lose access to their accounts, including associated data, features, and services.</p></li><li data-list-text="o"><p style="padding-top: 8pt;padding-left: 77pt;text-indent: -18pt;line-height: 146%;text-align: left;">Any pending transactions, lessons, or consultations will be canceled, except in cases where refunds or payments are required under applicable policies.</p></li></ul></li><li data-list-text=""><h1 style="padding-top: 8pt;padding-left: 40pt;text-indent: -17pt;text-align: left;">Unpaid Earnings<span class="p">:</span></h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l105"><li data-list-text="o"><p style="padding-left: 77pt;text-indent: -18pt;line-height: 148%;text-align: justify;">Educators, Practitioners, and Affiliates will retain access to any <b>unpaid earnings </b>accrued before the termination date, subject to the terms and conditions governing payouts.</p></li></ul></li><li data-list-text=""><h1 style="padding-top: 8pt;padding-left: 40pt;text-indent: -17pt;text-align: justify;">Refunds<span class="p">:</span></h1><ul id="l106"><li data-list-text="o"><p style="padding-top: 3pt;padding-left: 77pt;text-indent: -18pt;line-height: 145%;text-align: justify;">Eligible refunds for Students or Parents will be processed per Scholr’s refund policy, provided the termination does not result from misuse or violations.</p></li></ul></li></ul></li><li data-list-text="10.3"><h1 style="padding-top: 9pt;padding-left: 29pt;text-indent: -24pt;text-align: justify;">Reinstatement</h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l107"><li data-list-text=""><p style="padding-left: 41pt;text-indent: -18pt;line-height: 150%;text-align: justify;">Users may request a review of account termination by contacting Scholr’s support team. Reinstatement is at Scholr’s sole discretion and based on the circumstances surrounding the termination.</p></li></ul></li></ol></li><li data-list-text="11."><p class="s4" style="padding-top: 8pt;padding-left: 33pt;text-indent: -28pt;text-align: justify;">Liabilities and Disclaimers</p><p style="padding-top: 17pt;padding-left: 5pt;text-indent: 0pt;line-height: 150%;text-align: justify;">Scholr strives to provide a reliable and high-quality Platform but cannot guarantee uninterrupted access or specific results. This section outlines the limits of Scholr’s liability and the user’s responsibilities.</p><ol id="l108"><li data-list-text="11.1"><h1 style="padding-top: 8pt;padding-left: 28pt;text-indent: -23pt;text-align: justify;">General Disclaimers</h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l109"><li data-list-text=""><h1 style="padding-left: 40pt;text-indent: -17pt;text-align: left;">Educational Outcomes<span class="p">:</span></h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l110"><li data-list-text="o"><p style="padding-left: 77pt;text-indent: -18pt;line-height: 145%;text-align: justify;">Scholr does not warrant or guarantee specific educational achievements, skill acquisition, or career advancements from using its services.</p></li></ul></li><li data-list-text=""><h1 style="padding-top: 8pt;padding-left: 40pt;text-indent: -17pt;text-align: left;">Financial Earnings<span class="p">:</span></h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l111"><li data-list-text="o"><p style="padding-left: 77pt;text-indent: -18pt;line-height: 148%;text-align: justify;">Scholr makes no guarantees regarding the income potential for Educators, Practitioners, or Affiliates. Earnings are contingent on individual performance, engagement, and market demand.</p></li></ul></li></ul></li><li data-list-text="11.2"><h1 style="padding-top: 8pt;padding-left: 28pt;text-indent: -23pt;text-align: justify;">User Responsibilities</h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l112"><li data-list-text=""><p style="padding-left: 40pt;text-indent: -17pt;text-align: left;">Users are solely responsible for:</p><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l113"><li data-list-text="o"><p style="padding-left: 77pt;text-indent: -18pt;line-height: 145%;text-align: justify;">Ensuring they meet all eligibility requirements and prerequisites for their roles (e.g., valid certifications for Educators or licenses for Practitioners).</p></li><li data-list-text="o"><p style="padding-top: 9pt;padding-left: 76pt;text-indent: -17pt;text-align: left;">Maintaining the security and confidentiality of their accounts.</p><p style="text-indent: 0pt;text-align: left;"><br/></p></li><li data-list-text="o"><p style="padding-left: 76pt;text-indent: -17pt;text-align: left;">Using the Platform in compliance with local laws, regulations, and these Terms.</p><p style="text-indent: 0pt;text-align: left;"><br/></p></li></ul></li></ul></li><li data-list-text="11.3"><h1 style="padding-left: 28pt;text-indent: -23pt;text-align: justify;">Limitation of Liability</h1><ul id="l114"><li data-list-text=""><p style="padding-top: 3pt;padding-left: 40pt;text-indent: -17pt;text-align: left;">Scholr shall not be held liable for:</p><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l115"><li data-list-text="o"><h1 style="padding-left: 77pt;text-indent: -18pt;line-height: 146%;text-align: justify;">Service Interruptions<span class="p">: Downtime, delays, or disruptions caused by technical issues, maintenance, or external factors beyond Scholr’s control.</span></h1></li><li data-list-text="o"><h1 style="padding-top: 8pt;padding-left: 77pt;text-indent: -18pt;line-height: 145%;text-align: justify;">Third-Party Integrations<span class="p">: Errors, inaccuracies, or failures resulting from third- party tools, applications, or payment processors integrated into the Platform.</span></h1></li><li data-list-text="o"><h1 style="padding-top: 8pt;padding-left: 77pt;text-indent: -18pt;line-height: 148%;text-align: justify;">Indirect Damages<span class="p">: Consequential, incidental, or indirect damages, including but not limited to loss of data, revenue, or business opportunities, arising from the use or inability to use the Platform.</span></h1></li></ul></li></ul></li><li data-list-text="11.4"><h1 style="padding-top: 8pt;padding-left: 28pt;text-indent: -23pt;text-align: justify;">Indemnification</h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l116"><li data-list-text=""><p style="padding-left: 41pt;text-indent: -18pt;line-height: 150%;text-align: left;">Users agree to indemnify and hold harmless Scholr, its affiliates, employees, and partners from any claims, damages, or expenses arising from:</p><ul id="l117"><li data-list-text="o"><p style="padding-top: 7pt;padding-left: 76pt;text-indent: -17pt;text-align: left;">Violations of these Terms or applicable laws.</p><p style="text-indent: 0pt;text-align: left;"><br/></p></li><li data-list-text="o"><p style="padding-left: 76pt;text-indent: -17pt;text-align: left;">Misuse of the Platform or its services.</p><p style="text-indent: 0pt;text-align: left;"><br/></p></li><li data-list-text="o"><p style="padding-left: 77pt;text-indent: -18pt;line-height: 145%;text-align: justify;">Disputes between users, including but not limited to Students and Educators or Practitioners and clients.</p></li></ul></li></ul></li><li data-list-text="11.5"><h1 style="padding-top: 8pt;padding-left: 28pt;text-indent: -23pt;text-align: justify;">No Warranties</h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l118"><li data-list-text=""><p style="padding-left: 41pt;text-indent: -18pt;line-height: 150%;text-align: left;">Scholr provides its services “as is” and “as available,” without warranties of any kind, whether express or implied, including but not limited to:</p><ul id="l119"><li data-list-text="o"><p style="padding-top: 8pt;padding-left: 76pt;text-indent: -17pt;text-align: left;">Fitness for a particular purpose.</p><p style="text-indent: 0pt;text-align: left;"><br/></p></li><li data-list-text="o"><p style="padding-left: 76pt;text-indent: -17pt;text-align: left;">Non-infringement of third-party rights.</p><p style="text-indent: 0pt;text-align: left;"><br/></p></li><li data-list-text="o"><p style="padding-left: 76pt;text-indent: -17pt;text-align: left;">Reliability, accuracy, or completeness of content or services.</p><p style="text-indent: 0pt;text-align: left;"><br/></p></li></ul></li></ul></li></ol></li><li data-list-text="12."><p class="s4" style="padding-left: 33pt;text-indent: -28pt;text-align: left;">Dispute Resolution</p><p style="padding-top: 17pt;padding-left: 5pt;text-indent: 0pt;line-height: 150%;text-align: justify;">Scholr is committed to resolving disputes efficiently and fairly. This section outlines the process for addressing and resolving conflicts that may arise between users and Scholr or between users themselves.</p><ol id="l120"><li data-list-text="12.1"><h1 style="padding-top: 3pt;padding-left: 29pt;text-indent: -24pt;text-align: justify;">Initial Resolution Through Support</h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l121"><li data-list-text=""><p style="padding-left: 41pt;text-indent: -18pt;line-height: 150%;text-align: justify;">Users agree to first attempt to resolve any disputes or concerns through Scholr’s support channels by contacting <b>[support email address] </b>or submitting a request through the Platform’s help center.</p></li><li data-list-text=""><p style="padding-top: 8pt;padding-left: 41pt;text-indent: -18pt;line-height: 150%;text-align: justify;">Scholr will make reasonable efforts to investigate and address the matter promptly, aiming for an amicable resolution.</p></li></ul></li><li data-list-text="12.2"><h1 style="padding-top: 8pt;padding-left: 28pt;text-indent: -23pt;text-align: justify;">Arbitration or Mediation</h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l122"><li data-list-text=""><p style="padding-left: 41pt;text-indent: -18pt;line-height: 150%;text-align: justify;">If a dispute cannot be resolved through Scholr’s support channels, the parties agree to submit the matter to arbitration or mediation in accordance with South African law.</p><ul id="l123"><li data-list-text="o"><h1 style="padding-top: 8pt;padding-left: 77pt;text-indent: -18pt;line-height: 148%;text-align: justify;">Arbitration<span class="p">: The arbitration process will be conducted by a neutral arbitrator agreed upon by both parties. The decision of the arbitrator will be binding and enforceable in a court of competent jurisdiction.</span></h1></li><li data-list-text="o"><h1 style="padding-top: 8pt;padding-left: 77pt;text-indent: -18pt;line-height: 145%;text-align: justify;">Mediation<span class="p">: Mediation will involve a neutral mediator facilitating negotiations between the parties to reach a voluntary agreement.</span></h1></li></ul></li><li data-list-text=""><p style="padding-top: 8pt;padding-left: 41pt;text-indent: -18pt;line-height: 150%;text-align: justify;">The costs of arbitration or mediation will be borne equally by the parties unless otherwise decided by the arbitrator or mediator.</p></li></ul></li><li data-list-text="12.3"><h1 style="padding-top: 8pt;padding-left: 29pt;text-indent: -24pt;text-align: justify;">Jurisdiction</h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l124"><li data-list-text=""><p style="padding-left: 41pt;text-indent: -18pt;line-height: 150%;text-align: justify;">These Terms and any disputes arising from them are governed by the laws of <b>South Africa</b>, without regard to its conflict of law provisions.</p></li></ul></li><li data-list-text="12.4"><h1 style="padding-top: 8pt;padding-left: 29pt;text-indent: -24pt;text-align: justify;">Exceptions</h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l125"><li data-list-text=""><p style="padding-left: 41pt;text-indent: -18pt;line-height: 150%;text-align: justify;">Scholr reserves the right to seek injunctive or equitable relief in a court of competent jurisdiction to prevent unauthorized use of the Platform, infringement of intellectual property rights, or violations that threaten the Platform’s operations or reputation.</p></li></ul></li></ol></li><li data-list-text="13."><p class="s4" style="padding-top: 7pt;padding-left: 33pt;text-indent: -28pt;text-align: justify;">Amendments</p><p style="padding-top: 17pt;padding-left: 5pt;text-indent: 0pt;line-height: 150%;text-align: left;">Scholr may update these Terms and Conditions periodically to reflect changes in its services, legal requirements, or business practices.</p><ol id="l126"><li data-list-text="13.1"><h1 style="padding-top: 3pt;padding-left: 29pt;text-indent: -24pt;text-align: left;">Notification of Changes</h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l127"><li data-list-text=""><p style="padding-left: 40pt;text-indent: -17pt;text-align: left;">Scholr will notify users of any material updates to these Terms by:</p><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l128"><li data-list-text="o"><p style="padding-left: 76pt;text-indent: -17pt;text-align: left;">Posting the revised Terms on the Platform.</p><p style="text-indent: 0pt;text-align: left;"><br/></p></li><li data-list-text="o"><p style="padding-left: 77pt;text-indent: -18pt;line-height: 146%;text-align: left;">Sending an email notification to the user’s registered email address, where applicable.</p></li></ul></li></ul></li><li data-list-text="13.2"><h1 style="padding-top: 8pt;padding-left: 29pt;text-indent: -24pt;text-align: left;">User Acceptance</h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l129"><li data-list-text=""><p style="padding-left: 41pt;text-indent: -18pt;line-height: 150%;text-align: left;">Continued use of the Platform after the effective date of the updated Terms constitutes acceptance of the changes.</p></li><li data-list-text=""><p style="padding-top: 8pt;padding-left: 41pt;text-indent: -18pt;line-height: 150%;text-align: left;">Users who do not agree to the revised Terms must discontinue use of the Platform and may contact Scholr’s support team to deactivate their accounts.</p></li></ul></li><li data-list-text="13.3"><h1 style="padding-top: 8pt;padding-left: 29pt;text-indent: -24pt;text-align: left;">Review of Terms</h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l130"><li data-list-text=""><p style="padding-left: 41pt;text-indent: -18pt;line-height: 150%;text-align: left;">Users are encouraged to review these Terms periodically to remain informed about their rights and obligations.</p></li></ul></li></ol></li></ol><p class="s5" style="padding-top: 7pt;padding-left: 5pt;text-indent: 0pt;text-align: left;">Profile-Specific Sections</p><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><p style="padding-left: 5pt;text-indent: 0pt;line-height: 150%;text-align: justify;">Certain terms and responsibilities apply specifically to different user profiles on the Scholr Platform. Users must adhere to the following role-specific requirements in addition to the general Terms and Conditions:</p><ol id="l131"><li data-list-text="A."><h1 style="padding-top: 7pt;padding-left: 19pt;text-indent: -14pt;text-align: justify;">Educators</h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l132"><li data-list-text=""><h1 style="padding-left: 40pt;text-indent: -17pt;text-align: left;">Quality Standards<span class="p">:</span></h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l133"><li data-list-text="o"><p style="padding-left: 77pt;text-indent: -18pt;line-height: 146%;text-align: left;">Educators must comply with Scholr’s established quality standards to ensure the delivery of high-value, accurate, and engaging educational content.</p></li><li data-list-text="o"><p style="padding-top: 8pt;padding-left: 77pt;text-indent: -18pt;line-height: 145%;text-align: left;">Educators are required to complete a vetting process during registration, including the verification of credentials and experience.</p></li></ul></li><li data-list-text=""><h1 style="padding-top: 8pt;padding-left: 40pt;text-indent: -17pt;text-align: left;">Intellectual Property Compliance<span class="p">:</span></h1><ul id="l134"><li data-list-text="o"><p style="padding-top: 3pt;padding-left: 77pt;text-indent: -18pt;line-height: 145%;text-align: left;">All course materials, including videos, documents, and other resources, must be original or properly licensed.</p></li><li data-list-text="o"><p style="padding-top: 9pt;padding-left: 77pt;text-indent: -18pt;line-height: 145%;text-align: left;">Educators are prohibited from using, sharing, or distributing third-party intellectual property without obtaining the necessary permissions or licenses.</p></li></ul></li><li data-list-text=""><h1 style="padding-top: 8pt;padding-left: 40pt;text-indent: -17pt;text-align: left;">Ongoing Compliance<span class="p">:</span></h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l135"><li data-list-text="o"><p style="padding-left: 77pt;text-indent: -18pt;line-height: 146%;text-align: left;">Educators must maintain active profiles with updated qualifications and adhere to Scholr’s code of conduct.</p></li></ul></li></ul></li><li data-list-text="B."><h1 style="padding-top: 8pt;padding-left: 19pt;text-indent: -14pt;text-align: left;">Practitioners</h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l136"><li data-list-text=""><h1 style="padding-left: 40pt;text-indent: -17pt;text-align: left;">Licensing and Professional Standards<span class="p">:</span></h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l137"><li data-list-text="o"><p style="padding-left: 77pt;text-indent: -18pt;line-height: 146%;text-align: left;">Practitioners are responsible for maintaining valid licenses, certifications, and qualifications relevant to their professional field.</p></li><li data-list-text="o"><p style="padding-top: 8pt;padding-left: 77pt;text-indent: -18pt;line-height: 145%;text-align: left;">Practitioners must provide accurate and truthful information about their expertise and services during the registration and vetting process.</p></li></ul></li><li data-list-text=""><h1 style="padding-top: 9pt;padding-left: 40pt;text-indent: -17pt;text-align: left;">Compliance Audits<span class="p">:</span></h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l138"><li data-list-text="o"><p style="padding-left: 77pt;text-indent: -18pt;line-height: 145%;text-align: left;">Scholr reserves the right to audit practitioner profiles periodically to ensure compliance with legal, ethical, and professional standards.</p></li><li data-list-text="o"><p style="padding-top: 8pt;padding-left: 76pt;text-indent: -17pt;text-align: left;">Failure to meet these standards may result in account suspension or termination.</p><p style="text-indent: 0pt;text-align: left;"><br/></p></li></ul></li><li data-list-text=""><h1 style="padding-left: 40pt;text-indent: -17pt;text-align: left;">Service Delivery<span class="p">:</span></h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l139"><li data-list-text="o"><p style="padding-left: 77pt;text-indent: -18pt;line-height: 145%;text-align: left;">Practitioners must provide consultations and advice that align with their stated qualifications and adhere to the ethical guidelines of their profession.</p></li></ul></li></ul></li><li data-list-text="C."><h1 style="padding-top: 8pt;padding-left: 19pt;text-indent: -14pt;text-align: left;">Students/Parents</h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l140"><li data-list-text=""><h1 style="padding-left: 40pt;text-indent: -17pt;text-align: left;">Appropriate Use<span class="p">:</span></h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l141"><li data-list-text="o"><p style="padding-left: 77pt;text-indent: -18pt;line-height: 145%;text-align: left;">Students and parents must use the Platform for its intended educational purposes. Any misuse of the Platform may result in suspension or termination of access.</p></li><li data-list-text="o"><p style="padding-top: 3pt;padding-left: 77pt;text-indent: -18pt;line-height: 145%;text-align: left;">Parents/Guardians are required to supervise and manage the accounts of minor students, ensuring compliance with these Terms.</p></li></ul></li><li data-list-text=""><h1 style="padding-top: 9pt;padding-left: 40pt;text-indent: -17pt;text-align: left;">Refund Policy<span class="p">:</span></h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l142"><li data-list-text="o"><p style="padding-left: 77pt;text-indent: -18pt;line-height: 145%;text-align: left;">Refunds for pre-recorded courses or subscriptions are only applicable under specific circumstances, such as technical issues or non-delivery of content.</p></li><li data-list-text="o"><p style="padding-top: 8pt;padding-left: 77pt;text-indent: -18pt;line-height: 146%;text-align: left;">Refund requests must be submitted within seven (7) days of purchase and will be reviewed in accordance with Scholr’s refund policy.</p></li></ul></li></ul></li><li data-list-text="D."><h1 style="padding-top: 8pt;padding-left: 18pt;text-indent: -13pt;text-align: left;">Affiliates</h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l143"><li data-list-text=""><h1 style="padding-left: 40pt;text-indent: -17pt;text-align: left;">Ethical Promotion<span class="p">:</span></h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l144"><li data-list-text="o"><p style="padding-left: 77pt;text-indent: -18pt;line-height: 146%;text-align: left;">Affiliates are prohibited from misrepresenting Scholr’s services, using deceptive marketing tactics, or engaging in spam activities.</p></li><li data-list-text="o"><p style="padding-top: 8pt;padding-left: 77pt;text-indent: -18pt;line-height: 145%;text-align: left;">All promotional materials must align with Scholr’s guidelines and accurately reflect the Platform’s offerings.</p></li></ul></li><li data-list-text=""><h1 style="padding-top: 9pt;padding-left: 40pt;text-indent: -17pt;text-align: left;">Commission Forfeiture<span class="p">:</span></h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l145"><li data-list-text="o"><p style="padding-left: 77pt;text-indent: -18pt;line-height: 145%;text-align: left;">Commissions earned through fraudulent, unethical, or non-compliant practices will be forfeited.</p></li><li data-list-text="o"><p style="padding-top: 8pt;padding-left: 77pt;text-indent: -18pt;line-height: 146%;text-align: left;">Scholr reserves the right to withhold or revoke commissions pending investigation of reported misconduct.</p></li></ul></li></ul></li><li data-list-text="E."><h1 style="padding-top: 8pt;padding-left: 19pt;text-indent: -14pt;text-align: left;">Institutions</h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l146"><li data-list-text=""><h1 style="padding-left: 40pt;text-indent: -17pt;text-align: left;">Partnership Responsibilities<span class="p">:</span></h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l147"><li data-list-text="o"><p style="padding-left: 77pt;text-indent: -18pt;line-height: 146%;text-align: justify;">Institutions must adhere to Scholr’s partnership agreements, which outline mutual obligations, access rights, and operational terms.</p></li><li data-list-text="o"><p style="padding-top: 8pt;padding-left: 77pt;text-indent: -18pt;line-height: 148%;text-align: justify;">Institutions are responsible for ensuring that their representatives and participants comply with these Terms and use the Platform in accordance with its intended purposes.</p></li></ul></li><li data-list-text=""><h1 style="padding-top: 3pt;padding-left: 40pt;text-indent: -17pt;text-align: left;">Non-Compliance<span class="p">:</span></h1><p style="padding-top: 1pt;text-indent: 0pt;text-align: left;"><br/></p><ul id="l148"><li data-list-text="o"><p style="padding-left: 77pt;text-indent: -18pt;line-height: 148%;text-align: justify;">Scholr reserves the right to terminate partnerships if an institution is found to be in breach of the partnership agreement, engaging in unethical practices, or failing to comply with applicable laws and regulations.</p></li></ul></li></ul></li></ol><p class="s4" style="padding-top: 8pt;padding-left: 5pt;text-indent: 0pt;text-align: justify;">Acknowledgment of Terms</p><p style="padding-top: 17pt;padding-left: 5pt;text-indent: 0pt;line-height: 150%;text-align: justify;">By continuing to use the Scholr Platform, you acknowledge that you have read, understood, and agree to these Terms and Conditions. Failure to comply with these Terms may result in suspension, termination, or legal action as deemed appropriate by Scholr.</p>
						  </div>-->
						  <div class="form-group" id="divTerms">
							<input type="checkbox" name="terms_and_conditions" id="terms_and_conditions" required> &nbsp; <a href="../uploads/intitution/Scholr terms and conditions.pdf" target="_blank" type="application/pdf">Agree to terms and conditions</a>
						  </div>
						  <div class="g-recaptcha" data-sitekey="6LeXlP4qAAAAAAi4GfMvKEUOpMzYe3SU4kmk0roI"></div>
                  			<input type="hidden" name="do" value="user_signup" />
							  <input type="hidden" name="affiliate" value="<?php if(isset($_GET['c'])){echo $_GET['c'];}else{ echo 0;}?>" />
							  <center><button type="submit" class="btn btn-block" style="background: rgb(28,68,99);
background: -moz-linear-gradient(90deg, rgba(28,68,99,1) 29%, rgba(228,226,28,1) 48%, rgba(28,68,99,1) 67%);
background: -webkit-linear-gradient(90deg, rgba(28,68,99,1) 29%, rgba(228,226,28,1) 48%, rgba(28,68,99,1) 67%);
background: linear-gradient(90deg, rgba(28,68,99,1) 29%, rgba(228,226,28,1) 48%, rgba(28,68,99,1) 67%);" id="btnSubmit">Register</button></center>
							 <p>Already have an account? <a href="login.php">Login</a></p>
							 <center>		
							<!-- <a href="<// echo $client->createAuthUrl()"><img  width="50%" src="../uploads/web_light_sq_ctn@4x.png" alt=""></a></center>-->
                  		</div>
                	</form>
        		</div>
      		</div>      
		</div>
	</div><!--/.Modal--> 
<?php //}?>
<script>

function signup(){
//document.ready(function{	
	
	$('#loginFrom').modal({
		backdrop: 'static',
		keyboard: false
	});
	$('#loginFrom').modal('show');
};

  // Select multiple input fields by their IDs
  const inputFields = document.querySelectorAll("#name, #surname");

  inputFields.forEach((input) => {
    input.addEventListener("input", function (event) {
      let inputValue = event.target.value;
      let regex = /[^a-zA-Z\s]/g; // Only allows letters and spaces
      let errorMsg = event.target.nextElementSibling; // Get the corresponding error message element

      if (regex.test(inputValue)) {
        errorMsg.textContent = "Numbers and special characters are not allowed!";
        event.target.value = inputValue.replace(regex, ""); // Remove invalid characters
      } else {
        errorMsg.textContent = ""; // Clear error if valid
      }
    });
  });
  const wrapper = document.getElementById('customSelectWrapper');
  const selected = document.getElementById('selectedOption');
  const options = document.getElementById('optionsContainer');
  const hiddenInput = document.getElementById('account_type');

  selected.addEventListener('click', () => {
    options.style.display = options.style.display === 'block' ? 'none' : 'block';
  });

  document.querySelectorAll('.custom-option').forEach(option => {
    option.addEventListener('click', () => {
      const value = option.getAttribute('data-value');
      selected.textContent = option.textContent.trim();
      hiddenInput.value = value;
      options.style.display = 'none';

	   toggleDiv();
    });
  });

  // Close dropdown if clicked outside
  document.addEventListener('click', function(event) {
    if (!wrapper.contains(event.target)) {
      options.style.display = 'none';
    }
  });
//$("#divDegreeConfirmation").hide();
div1=document.getElementById("divDegreeConfirmation");
div2=document.getElementById("divCV");
div3=document.getElementById("divBio");
div4=document.getElementById("divPreference");
//div1.style.visibility = "hidden";
//div2.style.visibility = "hidden";
$('#divDegreeConfirmation').hide();
$('#divBio').hide();
$('#divCV').hide();
$('#divPassword').hide();
$('#divVPassword').hide();
$('#divPreference').hide();
function toggleDiv() {
    let value1 = document.getElementById("account_type").value;
    div1=document.getElementById("divDegreeConfirmation");
	div2=document.getElementById("divCV");
    if (value1 == "Teacher") {
       // div1.style.visibility = "visible";
		//div2.style.visibility = "visible";
		$('#divDegreeConfirmation').show();
		$('#divCV').show();
	       $('#divBio').show();
    }
    else {
       // div1.style.visibility = "hidden";
		//div2.style.visibility = "hidden";
		$('#divDegreeConfirmation').hide();
		$('#divCV').hide();
	         $('#divBio').hide();
    }
	if(value1=="Affiliator" || value1=="Student"){
		$('#divPassword').show();
		$('#divVPassword').show();
		if(value1=="Affiliator"){
			$('#divLanguage').hide();
		}
		
	}else{
		$('#divPassword').hide();
		$('#divVPassword').hide();
		if(value1=="Affiliator"){
		$('#divLanguage').show();
		}
	}
	if(value1=="Student"){
		$('#divPreference').show();
		// Get the current year
		const currentYear = new Date().getFullYear();

// Event listener for date input
document.getElementById('dobInput').addEventListener('change', function() {
  const dobb = new Date(this.value);
  const birthYear = dobb.getFullYear();
  
  // Calculate the age
  const age = currentYear - birthYear;

  // Show message about age
  if (age >= 18) {
	document.getElementById('ageMessage').textContent = `You are ${age} years old.`;
	document.getElementById('guardianDetails').style.display = "none"; // Hide guardian fields
  } else {
	document.getElementById('ageMessage').textContent = `You are ${age} years old. Register Guardian Details Below.`;
	document.getElementById('guardianDetails').style.display = "block"; // Show guardian fields
  }
});
	}else{
		$('#divPreference').hide();
	}

}

        // Function to toggle password visibility
        function togglePassword(inputId, icon) {
            const input = document.getElementById(inputId);
            if (input.type === "password") {
                input.type = "text";
                icon.textContent = "🙈"; // Change icon
            } else {
                input.type = "password";
                icon.textContent = "👁️"; // Revert icon
            }
        }

        // Function to check password match
        $(document).ready(function () {
            $("#Vpassword").on("input", function () {
                let password = $("#password").val();
                let confirmPassword = $(this).val();
                let message = $("#matchMessage");

                if (confirmPassword.length > 0) {
                    if (password === confirmPassword) {
                        message.text("✅ Passwords match").css("color", "green").fadeIn();
                    } else {
                        message.text("❌ Passwords do not match").css("color", "red").fadeIn();
                    }
                } else {
                    message.fadeOut();
                }
            });
        });

		 // Function to check password match
		 $(document).ready(function () {
            $("#password").on("input", function () {
                let password = $("#Vpassword").val();
                let confirmPassword = $(this).val();
                let message = $("#matchMessage");

                if (confirmPassword.length > 0) {
                    if (password === confirmPassword) {
                        message.text("✅ Passwords match").css("color", "green").fadeIn();
                    } else {
                        message.text("❌ Passwords do not match").css("color", "red").fadeIn();
                    }
                } else {
                    message.fadeOut();
                }
            });
        });

$("form").submit(function (e) {
//MSK-000098-form submit	
/*e.preventDefault(); // Prevent form submission

var recaptchaResponse = grecaptcha.getResponse(); // Get reCAPTCHA response

if (recaptchaResponse.length === 0) {
	alert("Please verify that you are not a robot.");
	return;
}*/

	var name = $('#name').val();
	var surname = $('#surname').val();
    var account_type = $('#account_type').val();
    var address = $('#address').val();
	 var bio = $('#biography').val();
	var phone = $('#phone').val();
	var terms = $('#terms_and_conditions').val();
	var gender = $('#gender').val();
    var uname = $('#email').val();
	var country = $('#country').val();
	var dob=$('#dobInput').val();

	
	//var cv_upload = document.getElementById("cv_upload").src;
	var cv_upload=$('#cv_upload').val();
	var yesDegree=$('#customRadio1').val();
	var noDegree=$('#customRadio2').val();
	if(account_type=='Affiliator'){
		var language = 'en';
	}else{
		var language = $('#language').val();
	}
	if(account_type != "Affiliator" || account_type != "Student"){
		var password = 123544546;
		var vpassword = 123544546;
	}else{
	var password = $('#password').val();
    var vpassword = $('#Vpassword').val();
	}
	
    if(name == ''){
		//MSK-00099-name
		$("#btnSubmit").attr("disabled", true);
		$('#divName').addClass('has-error has-feedback');	
		$('#divName').append('<span id="spanName" class="glyphicon glyphicon-remove form-control-feedback msk-set-color-tooltip" data-toggle="tooltip"    title="The Name is required" ></span>');	
			
		$("#name").keydown(function() {
			//MSK-00100-name
			$("#btnSubmit").attr("disabled", false);	
			$('#divName').removeClass('has-error has-feedback');
			$('#spanName').remove();
			
		});	
		
	}

	if(dob == ''){
		//MSK-00099-name
		$("#btnSubmit").attr("disabled", true);
		$('#dob').addClass('has-error has-feedback');	
		$('#dob').append('<span id="spanDob" class="glyphicon glyphicon-remove form-control-feedback msk-set-color-tooltip" data-toggle="tooltip"    title="The Date of birth is required" ></span>');	
			
		$("#dobInput").keydown(function() {
			//MSK-00100-Dob
			$("#btnSubmit").attr("disabled", false);	
			$('#dob').removeClass('has-error has-feedback');
			$('#spanDob').remove();
			
		});	
		
	}

    if(surname == ''){
		//MSK-00099-name
		$("#btnSubmit").attr("disabled", true);
		$('#divSurname').addClass('has-error has-feedback');	
		$('#divSurname').append('<span id="spanSurname" class="glyphicon glyphicon-remove form-control-feedback msk-set-color-tooltip" data-toggle="tooltip"    title="The Surname is required" ></span>');	
			
		$("#surname").keydown(function() {
			//MSK-00100-name
			$("#btnSubmit").attr("disabled", false);	
			$('#divSurname').removeClass('has-error has-feedback');
			$('#spanSurname').remove();
			
		});	
		
	}

    if(account_type == ''){
		//MSK-00099-name
		$("#btnSubmit").attr("disabled", true);
		$('#divType').addClass('has-error has-feedback');	
		$('#divType').append('<span id="spanType" class="glyphicon glyphicon-remove form-control-feedback msk-set-color-tooltip" data-toggle="tooltip"    title="The Type is required" ></span>');	
			
		$("#account_type").keydown(function() {
			//MSK-00100-name
			$("#btnSubmit").attr("disabled", false);	
			$('#divType').removeClass('has-error has-feedback');
			$('#spanType').remove();
			
		});	
		
	}
    if(account_type == 'Student'){
	var guardianName=$('#guardianNameInput').val();
	var guardianSurname=$('#guardianSurnameInput').val();
	var guardianEmail=$('#guardianEmailInput').val();
	var guardiandob=$('#guardianDobInput').val();
	var guardianPhone=$('#guardianPhoneInput').val();
	var guardianGender=$('#guardianGenderInput').val();
	var guardianAddress=$('#guardianAddressInput').val();
	//calculate age
	const currentYear = new Date().getFullYear();
	dob = new Date(dob);
    const birthYear = dob.getFullYear();
	console.log(birthYear);
  // Calculate the age
  const age = currentYear - birthYear;
  //console.log(age);
     if(age<18){
		if(guardianName == ''){
		//MSK-00099-name
		$("#btnSubmit").attr("disabled", true);
		$('#guardianName').addClass('has-error has-feedback');	
		$('#guardianName').append('<span id="spanguardianName" class="glyphicon glyphicon-remove form-control-feedback msk-set-color-tooltip" data-toggle="tooltip"    title="The Guarndian Name is required" ></span>');	
			
		$("#guardianNameInput").keydown(function() {
			//MSK-00100-name
			$("#btnSubmit").attr("disabled", false);	
			$('#guardianName').removeClass('has-error has-feedback');
			$('#spanguardianName').remove();
			
		});	
		
	}

	if(guardianSurname == ''){
		//MSK-00099-name
		$("#btnSubmit").attr("disabled", true);
		$('#guardianSurname').addClass('has-error has-feedback');	
		$('#guardianSurname').append('<span id="spanguardianSurname" class="glyphicon glyphicon-remove form-control-feedback msk-set-color-tooltip" data-toggle="tooltip"    title="The Guardian Surname is required" ></span>');	
			
		$("#guardianSurnameInput").keydown(function() {
			//MSK-00100-name
			$("#btnSubmit").attr("disabled", false);	
			$('#guardianSurname').removeClass('has-error has-feedback');
			$('#spanguardianSurname').remove();
			
		});	
		
	}

	if(guardianEmail == ''){
		//MSK-00099-name
		$("#btnSubmit").attr("disabled", true);
		$('#guardianEmail').addClass('has-error has-feedback');	
		$('#guardianEmail').append('<span id="spanEmailAddress" class="glyphicon glyphicon-remove form-control-feedback msk-set-color-tooltip" data-toggle="tooltip"    title="The Email Address is required" ></span>');	
			
		$("#guardianEmailInput").keydown(function() {
			//MSK-00100-name
			$("#btnSubmit").attr("disabled", false);	
			$('#guardianEmail').removeClass('has-error has-feedback');
			$('#spanEmailAddress').remove();
			
		});	
		
	}

	if(guardianAddress == ''){
		//MSK-00099-name
		$("#btnSubmit").attr("disabled", true);
		$('#guardianAddress').addClass('has-error has-feedback');	
		$('#guardianAddress').append('<span id="spanGAddress" class="glyphicon glyphicon-remove form-control-feedback msk-set-color-tooltip" data-toggle="tooltip"    title="The Address is required" ></span>');	
			
		$("#guardianAddressInput").keydown(function() {
			//MSK-00100-name
			$("#btnSubmit").attr("disabled", false);	
			$('#guardianAddress').removeClass('has-error has-feedback');
			$('#spanGAddress').remove();
			
		});	
		
	}

	if(guardianGender == ''){
		//MSK-00099-name
		$("#btnSubmit").attr("disabled", true);
		$('#guardianGender').addClass('has-error has-feedback');	
		$('#guardianGender').append('<span id="spanGGender" class="glyphicon glyphicon-remove form-control-feedback msk-set-color-tooltip" data-toggle="tooltip"    title="The Gender is required" ></span>');	
			
		$("#guardianGenderInput").keydown(function() {
			//MSK-00100-name
			$("#btnSubmit").attr("disabled", false);	
			$('#guardianGender').removeClass('has-error has-feedback');
			$('#spanGGender').remove();
			
		});	
		
	}

	if(guardianPhone == ''){
		//MSK-00099-name
		$("#btnSubmit").attr("disabled", true);
		$('#guardianPhone').addClass('has-error has-feedback');	
		$('#guardianPhone').append('<span id="spanPhone" class="glyphicon glyphicon-remove form-control-feedback msk-set-color-tooltip" data-toggle="tooltip"    title="The Phone is required" ></span>');	
			
		$("#guardianPhoneInput").keydown(function() {
			//MSK-00100-name
			$("#btnSubmit").attr("disabled", false);	
			$('#guardianPhone').removeClass('has-error has-feedback');
			$('#spanPhone').remove();
			
		});	
		
	}

	if(guardiandob == ''){
		//MSK-00099-name
		$("#btnSubmit").attr("disabled", true);
		$('#guardianDobInput').addClass('has-error has-feedback');	
		$('#guardianDobInput').append('<span id="spanGuardianDob" class="glyphicon glyphicon-remove form-control-feedback msk-set-color-tooltip" data-toggle="tooltip"    title="The Date of Birth is required" ></span>');	
			
		$("#guardianDobInput").keydown(function() {
			//MSK-00100-name
			$("#btnSubmit").attr("disabled", false);	
			$('#guardianDobInput').removeClass('has-error has-feedback');
			$('#spanGuardianDob').remove();
			
		});	
		
	}

	 }
	}

    if(address == ''){
		//MSK-00099-name
		$("#btnSubmit").attr("disabled", true);
		$('#divAddress').addClass('has-error has-feedback');	
		$('#divAddress').append('<span id="spanAddress" class="glyphicon glyphicon-remove form-control-feedback msk-set-color-tooltip" data-toggle="tooltip"    title="The Address is required" ></span>');	
			
		$("#address").keydown(function() {
			//MSK-00100-name
			$("#btnSubmit").attr("disabled", false);	
			$('#divAddress').removeClass('has-error has-feedback');
			$('#spanAddress').remove();
			
		});	
		
	}

    if(phone == ''){
		//MSK-00099-name
		$("#btnSubmit").attr("disabled", true);
		$('#divPhone').addClass('has-error has-feedback');	
		$('#divPhone').append('<span id="spanPhone" class="glyphicon glyphicon-remove form-control-feedback msk-set-color-tooltip" data-toggle="tooltip"    title="The Phone is required" ></span>');	
			
		$("#phone").keydown(function() {
			//MSK-00100-name
			$("#btnSubmit").attr("disabled", false);	
			$('#divPhone').removeClass('has-error has-feedback');
			$('#spanPhone').remove();
			
		});	
		
	}

    if(gender == ''){
		//MSK-00099-name
		$("#btnSubmit").attr("disabled", true);
		$('#divGender').addClass('has-error has-feedback');	
		$('#divGender').append('<span id="spanGender" class="glyphicon glyphicon-remove form-control-feedback msk-set-color-tooltip" data-toggle="tooltip"    title="The Gender is required" ></span>');	
			
		$("#gender").keydown(function() {
			//MSK-00100-name
			$("#btnSubmit").attr("disabled", false);	
			$('#divGender').removeClass('has-error has-feedback');
			$('#spanGender').remove();
			
		});	
		
	}
	
	if(uname == ''){
		//MSK-00099-name
		$("#btnSubmit").attr("disabled", true);
		$('#divEmail').addClass('has-error has-feedback');	
		$('#divEmail').append('<span id="spanEmail" class="glyphicon glyphicon-remove form-control-feedback msk-set-color-tooltip" data-toggle="tooltip"    title="The Email is required" ></span>');	
			
		$("#email").keydown(function() {
			//MSK-00100-name
			$("#btnSubmit").attr("disabled", false);	
			$('#divEmail').removeClass('has-error has-feedback');
			$('#spanEmail').remove();
			
		});	
		
	}

	if(terms == ''){
		//MSK-00099-name
		$("#btnSubmit").attr("disabled", true);
		$('#divTerms').addClass('has-error has-feedback');	
		$('#divTerms').append('<span id="spanTerms" class="glyphicon glyphicon-remove form-control-feedback msk-set-color-tooltip" data-toggle="tooltip"    title="The Agree to terms and conditions" ></span>');	
			
		$("#terms_and_conditions").keydown(function() {
			//MSK-00100-name
			$("#btnSubmit").attr("disabled", false);	
			$('#divTerms').removeClass('has-error has-feedback');
			$('#spanTerms').remove();
			
		});	
		
	}

	if(language == ''){
		//MSK-00099-name
		$("#btnSubmit").attr("disabled", true);
		$('#divLanguage').addClass('has-error has-feedback');	
		$('#divLanguage').append('<span id="spanLanguage" class="glyphicon glyphicon-remove form-control-feedback msk-set-color-tooltip" data-toggle="tooltip"    title="The Preferred Language is required" ></span>');	
			
		$("#language").keydown(function() {
			//MSK-00100-name
			$("#btnSubmit").attr("disabled", false);	
			$('#divLanguage').removeClass('has-error has-feedback');
			$('#spanLanguage').remove();
			
		});	
		
	}

	if(country == ''){
		//MSK-00099-country
		$("#btnSubmit").attr("disabled", true);
		$('#divcountry').addClass('has-error has-feedback');	
		$('#divcountry').append('<span id="spancountry" class="glyphicon glyphicon-remove form-control-feedback msk-set-color-tooltip" data-toggle="tooltip"    title="The Country is required" ></span>');	
			
		$("#country").keydown(function() {
			//MSK-00100-country
			$("#btnSubmit").attr("disabled", false);	
			$('#divcountry').removeClass('has-error has-feedback');
			$('#spancountry').remove();
			
		});	
		
	}

	if(account_type=='Teacher'){
		if(yesDegree==''){
         		//MSK-00099-name
		$("#btnSubmit").attr("disabled", true);
		$('#divDegreeConfirmation').addClass('has-error has-feedback');	
		$('#divDegreeConfirmation').append('<span id="spanDegreeConfirmation" class="glyphicon glyphicon-remove form-control-feedback msk-set-color-tooltip" data-toggle="tooltip"    title="A degree is required" ></span>');	
			
		$("#customRadio1").keydown(function() {
			//MSK-00100-name
			$("#btnSubmit").attr("disabled", false);	
			$('#divDegreeConfirmation').removeClass('has-error has-feedback');
			$('#spanDegreeConfirmation').remove();
			
		});	
		
		}
		if(cv_upload==''){
			$("#btnSubmit").attr("disabled", true);
		$('#divCV').addClass('has-error has-feedback');	
		$('#divCV').append('<span id="spanCV" class="glyphicon glyphicon-remove form-control-feedback msk-set-color-tooltip" data-toggle="tooltip"    title="The Curriculum Vitae is required" ></span>');	
			
		$("#CV").keydown(function() {
			//MSK-00100-name
			$("#btnSubmit").attr("disabled", false);	
			$('#cv_upload').removeClass('has-error has-feedback');
			$('#spanCV').remove();
			
		});	
		}else{
	const fileInput = document.getElementById("cv_upload");
  const file = fileInput.files[0];
  const errorEl = document.getElementById("cvError");
  
  errorEl.style.display = "none"; // Clear old error
  errorEl.textContent = "";

  if (file) {
    const maxSize = 1 * 1024 * 1024; // 1MB

    if (file.size > maxSize) {
      e.preventDefault();
      errorEl.textContent = "File size must not exceed 1MB.";
      errorEl.style.display = "block";
      fileInput.classList.add("is-invalid"); // Optional for Bootstrap styling
    }
  }
		}
		if(bio==''){
			$("#btnSubmit").attr("disabled", true);
		$('#divBio').addClass('has-error has-feedback');	
		$('#divBio').append('<span id="spanBio" class="glyphicon glyphicon-remove form-control-feedback msk-set-color-tooltip" data-toggle="tooltip"    title="The Biography required" ></span>');	
			
		$("#biography").keydown(function() {
			//MSK-00100-name
			$("#btnSubmit").attr("disabled", false);	
			$('#biography').removeClass('has-error has-feedback');
			$('#spanBio').remove();
			
		});	
		}

	}
	
	
	if(password == ''){
		//MSK-00099-name
		$("#btnSubmit").attr("disabled", true);
		$('#divPassword').addClass('has-error has-feedback');	
		$('#divPassword').append('<span id="spanPassword" class="glyphicon glyphicon-remove form-control-feedback msk-set-color-tooltip" data-toggle="tooltip"    title="The password is required" ></span>');	
			
		$("#password").keydown(function() {
			//MSK-00100-name
			$("#btnSubmit").attr("disabled", false);	
			$('#divPassword').removeClass('has-error has-feedback');
			$('#spanPassword').remove();
			
		});	
		
	}
	
	/*if(vpassword == ''){
		//MSK-00099-name
		$("#btnSubmit").attr("disabled", true);
		$('#divVPassword').addClass('has-error has-feedback');	
		$('#divVPassword').append('<span id="spanPassword" class="glyphicon glyphicon-remove form-control-feedback msk-set-color-tooltip" data-toggle="tooltip"    title="Verified Password is required" ></span>');	
			
		$("#vpassword").keydown(function() {
			//MSK-00100-name
			$("#btnSubmit").attr("disabled", false);	
			$('#divPassword').removeClass('has-error has-feedback');
			$('#spanPassword').remove();
			
		});	
		
	}*/

    if(password != vpassword){
		//MSK-00099-name
		$("#btnSubmit").attr("disabled", true);
		$('#divVPassword').addClass('has-error has-feedback');	
		$('#divVPassword').append('<span id="spanVPassword" class="glyphicon glyphicon-remove form-control-feedback msk-set-color-tooltip" data-toggle="tooltip"    title="The Password do not Match!" ></span>');	
			
		$("#Vpassword").keydown(function() {
			//MSK-00100-name
			$("#btnSubmit").attr("disabled", false);	
			$('#divVPassword').removeClass('has-error has-feedback');
			$('#spanVPassword').remove();
			
		});	
		
	}
	
	if(uname == '' || password == '' || name=='' || gender=='' || phone=='' || address=='' || account_type=='' || vpassword=='' || surname=='' || language=='' || country=='' || dob=='' ){
		//MSK-000098- form validation failed
		$("#btnSubmit").attr("disabled", true);
		e.preventDefault();
		return false;
			
	}else{
		$("#btnSubmit").attr("disabled", false);
		
	}


});

$(document).ready(function() {
    $('.js-example-basic-multiple').select2();
});
</script>

<!--warning! - Email or Password is Incorrect-->
	<div class="modal fade" id="signup_email_error" tabindex="-1" role="dialog" aria-labelledby="insert_alert1" aria-hidden="true">
    	<div class="modal-dialog">    
      		<div class="modal-content">
        		<div class="modal-header bg-red-active">
          			<button type="button" class="close" data-dismiss="modal" aria-hidden="true"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span></button>
          			<h4>Information</h4>
        		</div>
        		<div class="modal-body bgColorWhite">
        			<strong style="color:red; font-size:14px">Warning!</strong> Email already exists.
        		</div>
			</div>
		</div>
	</div><!--/.Modal-->
	
<!--warning! - Email or Password is Incorrect-->
<div class="modal fade" id="signup_recapture_error" tabindex="-1" role="dialog" aria-labelledby="insert_alert1" aria-hidden="true">
    	<div class="modal-dialog">    
      		<div class="modal-content">
        		<div class="modal-header bg-red-active">
          			<button type="button" class="close" data-dismiss="modal" aria-hidden="true"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span></button>
          			<h4>Information</h4>
        		</div>
        		<div class="modal-body bgColorWhite">
        			<strong style="color:red; font-size:14px">warning!</strong> "CAPTCHA validation failed!.
        		</div>
			</div>
		</div>
	</div><!--/.Modal-->

	<!--warning! - FILE UPLOAD PDF Incorrect-->
	<div class="modal fade" id="signup_file_error" tabindex="-1" role="dialog" aria-labelledby="insert_alert1" aria-hidden="true">
    	<div class="modal-dialog">    
      		<div class="modal-content">
        		<div class="modal-header bg-red-active">
          			<button type="button" class="close" data-dismiss="modal" aria-hidden="true"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span></button>
          			<h4>Warning</h4>
        		</div>
        		<div class="modal-body bgColorWhite">
        			<strong style="color:blue; font-size:14px">Error!</strong> Only PDFs are required when uploading files
        		</div>
			</div>
		</div>
	</div><!--/.Modal-->

	<!--Warnning! - FILE UPLOAD PDF Incorrect-->
	<div class="modal fade" id="signup_degree_error" tabindex="-1" role="dialog" aria-labelledby="insert_alert1" aria-hidden="true">
    	<div class="modal-dialog">    
      		<div class="modal-content">
        		<div class="modal-header bg-red-active">
          			<button type="button" class="close" data-dismiss="modal" aria-hidden="true"><span class="glyphicon glyphicon-remove" aria-hidden="true"></span></button>
          			<h4>Warning</h4>
        		</div>
        		<div class="modal-body bgColorWhite">
        			<strong style="color:blue; font-size:14px">Error!</strong> Degree is a must when applying.
        		</div>
			</div>
		</div>
	</div><!--/.Modal-->

<?php
if(isset($_GET["do"])&&($_GET["do"]=="login_error")){
//MSK-000143-6-PHP-JS-INSERT
 
	$msg=$_GET['msg'];
	
	if($msg==1){
		echo"
			<script>
			
			var myModal = $('#login_error');
			myModal.modal('show');
			
    		myModal.data('hideInterval', setTimeout(function(){
    			myModal.modal('hide');
    		}, 3000));
						
			</script>
		";
	
	}
	
}
if(isset($_GET["alert_message"])){
	//MSK-000143-6-PHP-JS-INSERT
	 
		$msg=$_GET['alert_message'];
		
		if($msg==4){
			echo"
				<script>
				
				var myModal = $('#signup_file_error');
				myModal.modal('show');
				
				myModal.data('hideInterval', setTimeout(function(){
					myModal.modal('hide');
				}, 10000));
							
				</script>
			";
		
		}
		if($msg==3){
			echo"
				<script>
				
				var myModal = $('#signup_degree_error');
				myModal.modal('show');
				
				myModal.data('hideInterval', setTimeout(function(){
					myModal.modal('hide');
				}, 10000));
							
				</script>
			";
		
		}
		if($msg==5){
			echo"
				<script>
				
				var myModal = $('#signup_email_error');
				myModal.modal('show');
				
				myModal.data('hideInterval', setTimeout(function(){
					myModal.modal('hide');
				}, 10000));
							
				</script>
			";
		
		}
		if($msg==7){
			echo"
				<script>
				
				var myModal = $('#signup_recapture_error');
				myModal.modal('show');
				
				myModal.data('hideInterval', setTimeout(function(){
					myModal.modal('hide');
				}, 10000));
							
				</script>
			";
		
		}
		
	}
?>

<!--redirect your own url when clicking browser back button -->
</body>
<script>
  /* const phoneInputField = document.querySelector("#phone");
   const phoneInput = window.intlTelInput(phoneInputField, {
     utilsScript:
       "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js",
   });*/

   const phoneInput = document.querySelector("#phone");
  const countrySelect = document.querySelector("#country");

  // Map country names to country codes
  const countryNameToCode = {
  "Afghanistan": "AF",
  "Albania": "AL",
  "Algeria": "DZ",
  "Andorra": "AD",
  "Angola": "AO",
  "Antigua and Barbuda": "AG",
  "Argentina": "AR",
  "Armenia": "AM",
  "Australia": "AU",
  "Austria": "AT",
  "Azerbaijan": "AZ",
  "Bahamas": "BS",
  "Bahrain": "BH",
  "Bangladesh": "BD",
  "Barbados": "BB",
  "Belarus": "BY",
  "Belgium": "BE",
  "Belize": "BZ",
  "Benin": "BJ",
  "Bhutan": "BT",
  "Bolivia": "BO",
  "Bosnia and Herzegovina": "BA",
  "Botswana": "BW",
  "Brazil": "BR",
  "Brunei": "BN",
  "Bulgaria": "BG",
  "Burkina Faso": "BF",
  "Burundi": "BI",
  "Cabo Verde": "CV",
  "Cambodia": "KH",
  "Cameroon": "CM",
  "Canada": "CA",
  "Central African Republic": "CF",
  "Chad": "TD",
  "Chile": "CL",
  "China": "CN",
  "Colombia": "CO",
  "Comoros": "KM",
  "Congo (Congo-Brazzaville)": "CG",
  "Congo (Congo-Kinshasa)": "CD",
  "Costa Rica": "CR",
  "Croatia": "HR",
  "Cuba": "CU",
  "Cyprus": "CY",
  "Czechia": "CZ",
  "Denmark": "DK",
  "Djibouti": "DJ",
  "Dominica": "DM",
  "Dominican Republic": "DO",
  "Ecuador": "EC",
  "Egypt": "EG",
  "El Salvador": "SV",
  "Equatorial Guinea": "GQ",
  "Eritrea": "ER",
  "Estonia": "EE",
  "Eswatini (Swaziland)": "SZ",
  "Ethiopia": "ET",
  "Fiji": "FJ",
  "Finland": "FI",
  "France": "FR",
  "Gabon": "GA",
  "Gambia": "GM",
  "Georgia": "GE",
  "Germany": "DE",
  "Ghana": "GH",
  "Greece": "GR",
  "Grenada": "GD",
  "Guatemala": "GT",
  "Guinea": "GN",
  "Guinea-Bissau": "GW",
  "Guyana": "GY",
  "Haiti": "HT",
  "Honduras": "HN",
  "Hungary": "HU",
  "Iceland": "IS",
  "India": "IN",
  "Indonesia": "ID",
  "Iran": "IR",
  "Iraq": "IQ",
  "Ireland": "IE",
  "Israel": "IL",
  "Italy": "IT",
  "Jamaica": "JM",
  "Japan": "JP",
  "Jordan": "JO",
  "Kazakhstan": "KZ",
  "Kenya": "KE",
  "Kuwait": "KW",
  "Kyrgyzstan": "KG",
  "Laos": "LA",
  "Latvia": "LV",
  "Lebanon": "LB",
  "Lesotho": "LS",
  "Liberia": "LR",
  "Libya": "LY",
  "Liechtenstein": "LI",
  "Lithuania": "LT",
  "Luxembourg": "LU",
  "Madagascar": "MG",
  "Malawi": "MW",
  "Malaysia": "MY",
  "Maldives": "MV",
  "Mali": "ML",
  "Malta": "MT",
  "Mauritania": "MR",
  "Mauritius": "MU",
  "Mexico": "MX",
  "Moldova": "MD",
  "Monaco": "MC",
  "Mongolia": "MN",
  "Montenegro": "ME",
  "Morocco": "MA",
  "Mozambique": "MZ",
  "Myanmar (Burma)": "MM",
  "Namibia": "NA",
  "Nepal": "NP",
  "Netherlands": "NL",
  "New Zealand": "NZ",
  "Nicaragua": "NI",
  "Niger": "NE",
  "Nigeria": "NG",
  "North Korea": "KP",
  "North Macedonia": "MK",
  "Norway": "NO",
  "Oman": "OM",
  "Pakistan": "PK",
  "Palestine": "PS",
  "Panama": "PA",
  "Papua New Guinea": "PG",
  "Paraguay": "PY",
  "Peru": "PE",
  "Philippines": "PH",
  "Poland": "PL",
  "Portugal": "PT",
  "Qatar": "QA",
  "Romania": "RO",
  "Russia": "RU",
  "Rwanda": "RW",
  "Saudi Arabia": "SA",
  "Senegal": "SN",
  "Serbia": "RS",
  "Seychelles": "SC",
  "Sierra Leone": "SL",
  "Singapore": "SG",
  "Slovakia": "SK",
  "Slovenia": "SI",
  "Solomon Islands": "SB",
  "Somalia": "SO",
  "South Africa": "ZA",
  "South Korea": "KR",
  "South Sudan": "SS",
  "Spain": "ES",
  "Sri Lanka": "LK",
  "Sudan": "SD",
  "Suriname": "SR",
  "Sweden": "SE",
  "Switzerland": "CH",
  "Syria": "SY",
  "Taiwan": "TW",
  "Tajikistan": "TJ",
  "Tanzania": "TZ",
  "Thailand": "TH",
  "Togo": "TG",
  "Trinidad and Tobago": "TT",
  "Tunisia": "TN",
  "Turkey": "TR",
  "Turkmenistan": "TM",
  "Uganda": "UG",
  "Ukraine": "UA",
  "United Arab Emirates": "AE",
  "United Kingdom": "GB",
  "United States": "US",
  "Uruguay": "UY",
  "Uzbekistan": "UZ",
  "Vanuatu": "VU",
  "Vatican City": "VA",
  "Venezuela": "VE",
  "Vietnam": "VN",
  "Yemen": "YE",
  "Zambia": "ZM",
  "Zimbabwe": "ZW"
  }

   const iti = window.intlTelInput(phoneInput, {
    initialCountry: "auto",
    geoIpLookup: function(callback) {
      fetch("https://ipwho.is/") // Auto-detect user's country without API key
        .then(response => response.json())
        .then(data => {
          if (data && data.country_code) {
            iti.setCountry(data.country_code); // Set phone input country
            let countryName = Object.keys(countryNameToCode).find(
              key => countryNameToCode[key] === data.country_code
            );
            if (countryName) {
              countrySelect.value = countryName; // Set country name in dropdown
            }
          }
        })
        .catch(() => callback("US")); // Default to US if request fails
    },
    utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.19/js/utils.js"
  });

  // When user selects a country name, update the phone input
  countrySelect.addEventListener("change", function () {
    let countryCode = countryNameToCode[this.value]; // Convert name to code
    if (countryCode) {
      iti.setCountry(countryCode);
    }
  });
 </script>
 <!-- Load reCAPTCHA API -->
<script src="https://www.google.com/recaptcha/api.js" async defer></script>
