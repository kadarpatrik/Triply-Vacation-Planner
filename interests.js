const interests = [
  // Culture & Arts
  "Museums",
  "Art Galleries",
  "Theater & Performing Arts",
  "Live Music & Concerts",
  "Historical Sites",
  "Architecture",

  // Entertainment & Nightlife
  "Escape Rooms",
  "Cinemas & Movies",
  "Stand-up Comedy",
  "Board Games & Tabletop",
  "Video Games & Esports",
  "Arcades & VR Gaming",
  "Cocktail Bars & Speakeasies",
  "Rooftop Bars",
  "Craft Beer & Microbreweries",

  // Food & Culinary
  "Coffee Shops & Cafés",
  "Pizzerias & Pizza",
  "Flea & Antique Markets",
  "Street Food & Food Trucks",
  "Fine Dining",
  "Wine Tasting & Vineyards",
  "Baking & Pastry",

  // Outdoor & Active
  "Hiking & Nature",
  "Camping & Glamping",
  "Parks & Botanical Gardens",
  "Fitness & Gym",
  "Yoga & Pilates",
  "Cycling & Biking",

  // Lifestyle & Hobbies
  "Bookstores & Libraries",
  "Thrifting & Vintage Shopping",
  "Photography",
  "Cooking Classes",
  "Pottery & Crafts",
  "Play Music"
];

const selfInterests = [];

const topicList = document.getElementById("topicListUl")
const selfTopicList = document.getElementById("personalTopicsUl")

interests.forEach((inter, i) => {
    topicList.innerHTML += `<li><button class="interestButton" onclick="addInterst(${i})">${inter}</button></li>`
});

function addInterst(index){
    if(!selfInterests.includes(interests[index])){
        selfInterests.push(interests[index]);
    }
    
    refreshSelfInterests();
}

function removeInterest(index){
    selfInterests.splice(index, 1);
    refreshSelfInterests();
}

function refreshSelfInterests(){
    selfTopicList.innerHTML = "";
    selfInterests.forEach((inter,i) => {
        selfTopicList.innerHTML += `<li><button class="interestButton" onclick="removeInterest(${i})">${inter}</button></li>`
    })
}