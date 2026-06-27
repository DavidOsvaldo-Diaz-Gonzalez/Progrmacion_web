const {app, BrowserWindow } = require("electron");

function createWindow (){
const win= new BrowserWindow({
height :800,
width :1000
});

win.loadURL("http://localhost/Vukcanizadora/");
}       
app.whenReady().then (createWindow);

