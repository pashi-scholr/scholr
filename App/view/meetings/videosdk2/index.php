<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scholr meetings</title>
       <link rel="icon" href="../../../uploads/scholr_logo.png">
</head>
<body>
  <?php
  session_start();
 
  require_once('../../../controller/config.php');
  //dd($_SESSION['type']);
  $topic=$_GET['t'];
  $get_title=selectOne('subject',['id'=>$topic]);
  $title=$get_title['name'];    
      if(isset($_SESSION['type']) && $_SESSION['type']=="Teacher"){
         $bolean='true';
      }
      else{ 
        $bolean='false';
        }?>

    <script>
        var script = document.createElement("script");
        script.type = "text/javascript";

        script.addEventListener("load", function (event) {
            const url = new URLSearchParams(window.location.search);

          const config = {
            name: "",
            meetingId: url.get("meetingId"), // Get meeting id from params.
            apiKey: "198cb10c-c9b2-4733-8259-b62a964f10c0",
      
            containerId: null,
      
            micEnabled: true,
            webcamEnabled: true,
            participantCanToggleSelfWebcam: true,
            participantCanToggleSelfMic: true,
      
            chatEnabled: true,
            raiseHandEnabled:true,
            screenShareEnabled: true,

            joinScreen: {
             visible: true,
             title: <?php echo "'".$title."'";?>,
            // meetingUrl: "https://scholrs.com/scholr/app/view/meetings/videosdk2/index.php",
  },
      realtimeTranscription:{
        enabled: true,
        visible: true,
      },

      videoConfig:{
        resolution: "h1080_w1920p",
        optimizationMode: "motion", //text,detail
        multiStream: true,
      },
  recording: {
    enabled: <?php echo $bolean;?> ,
    webhookUrl: "https://app.scholrs.com/scholr/app/view/meetings/videosdk2/index.php/callback", ///to be changed to the actual 
    // awsDirPath: `/meeting-recordings/${meetingId}/`, // Pass it only after configuring your S3 Bucket credentials on Video SDK dashboard
    autoStart: false,
    theme: "DARK", // DARK || LIGHT || DEFAULT

    layout: {
      type: "SIDEBAR", // "SPOTLIGHT" | "SIDEBAR" | "GRID"
      priority: "SPEAKER", // "SPEAKER" | "PIN",
      gridSize: 3,
    },
  },


  livestream: {
    autoStart:  <?php echo $bolean;?>,
    enabled:  <?php echo $bolean;?>,
    theme: "DARK", // DARK || LIGHT || DEFAULT
  },
        
  theme: "DARK", // DARK || LIGHT || DEFAULT
  
   // ...
   whiteboardEnabled: true,

  /*waitingScreen: {
    imageUrl: "https://app.scholrs.com/scholr/app/uploads/scholr_logo.png",
    text: "Connecting to the meeting...",
  },*/



   // ...branding and domain whitelisting in the dashboard
   branding: {
    enabled: true,
    logoURL:
      "https://app.scholrs.com/scholr/app/uploads/scholr_logo.png",
    name: "",
    poweredBy: false,
  },


   // ...customize permissions
   permissions: {
    askToJoin: false,
    toggleParticipantWebcam: false,
    toggleParticipantMic: false,
    toggleParticipantScreenshare: false,
    drawOnWhiteboard: true,
    toggleWhiteboard: true,
    toggleLivestream:  <?php echo $bolean;?>,
    toggleRecording:  <?php echo $bolean;?>,
    endMeeting:  <?php echo $bolean;?>,
    removeParticipant:  <?php echo $bolean;?>,
    canCreatePoll: <?php echo $bolean;?>,
    toggleRealtimeTranscription: true,
    pin:<?php echo $bolean;?>,
    changeLayout: true,

  },
  // ...
  /*
      
           Other Feature Properties
            
            */
          };
      
          const meeting = new VideoSDKMeeting();
          meeting.init(config);
        });
      
        script.src =
          "https://sdk.videosdk.live/rtc-js-prebuilt/0.3.42/rtc-js-prebuilt.js";
        document.getElementsByTagName("head")[0].appendChild(script);
      </script>
      
</body>
</html>
