#!/usr/bin/env bash
set -euo pipefail

OUT=/usr/local/share/udo-audio
BASE_VOICE=en-gb
TMP=$(mktemp -d)
trap 'rm -rf "$TMP"' EXIT
mkdir -p "$OUT"

# Verify that the installed local eSpeak-NG package provides three distinct
# timbre profiles for this level's base accent. Fail the image build if not.
for profile in f2 m3 f4; do
  probe="$TMP/voice-profile-${profile}.wav"
  espeak-ng -v "${BASE_VOICE}+${profile}" -s 160 -p 55 -a 175 -w "$probe" "Voice profile check."
  test -s "$probe"
done
cmp -s "$TMP/voice-profile-f2.wav" "$TMP/voice-profile-m3.wav" && {
  echo "eSpeak-NG f2 and m3 profiles are identical for $BASE_VOICE" >&2
  exit 1
}
cmp -s "$TMP/voice-profile-f2.wav" "$TMP/voice-profile-f4.wav" && {
  echo "eSpeak-NG f2 and f4 profiles are identical for $BASE_VOICE" >&2
  exit 1
}
cmp -s "$TMP/voice-profile-m3.wav" "$TMP/voice-profile-f4.wav" && {
  echo "eSpeak-NG m3 and f4 profiles are identical for $BASE_VOICE" >&2
  exit 1
}


make_dialogue() {
  filename="$1"
  list="$TMP/$filename.txt"
  : > "$list"
  n=0
  while IFS='|' read -r speaker text; do
    [ -z "$speaker" ] && continue
    n=$((n + 1))
    case "$speaker" in
      A) voice="${BASE_VOICE}+f2"; pitch=58 ;;
      B) voice="${BASE_VOICE}+m3"; pitch=52 ;;
      C) voice="${BASE_VOICE}+f4"; pitch=55 ;;
      *) echo "Unknown speaker '$speaker' in $filename" >&2; return 1 ;;
    esac
    wav="$TMP/$filename"_"$n.wav"
    espeak-ng -v "$voice" -s 160 -p "$pitch" -a 175 -g 3 -w "$wav" "$text"
    printf "file '%s'\n" "$wav" >> "$list"
    silence="$TMP/silence_$n.wav"
    ffmpeg -y -loglevel error -f lavfi -i anullsrc=r=22050:cl=mono -t 0.32 -c:a pcm_s16le "$silence"
    printf "file '%s'\n" "$silence" >> "$list"
  done
  ffmpeg -y -loglevel error -f concat -safe 0 -i "$list" -c:a libmp3lame -b:a 64k -ar 22050 -ac 1 "$OUT/$filename.mp3"
}

make_dialogue udo_c1_u25_dialogue <<'DIALOGUE'
A|The proposal is to close Harbour Street to private cars from June.
B|Not only would that reduce congestion, but it might also improve air quality.
C|I support the idea, although residents must still be able to reach their homes.
A|Under no circumstances should emergency vehicles be delayed.
B|We will consult shop owners before the final decision.
C|Only after the consultation should the council publish the timetable.
DIALOGUE

make_dialogue udo_c1_u26_dialogue <<'DIALOGUE'
A|Microfinance means offering very small loans to people who have no access to ordinary banks.
B|A typical borrower may be a woman running a tiny business.
A|Lenders often organise borrowers in groups of five, whose members guarantee one another's loans.
B|The repayment rate can reach ninety-five per cent, although interest rates may also be high because administering thousands of small loans is expensive.
A|It is not the loans themselves that lift people out of poverty; rather, it is the combination of credit, training and savings services.
DIALOGUE

make_dialogue udo_c1_u27_dialogue <<'DIALOGUE'
A|For our media literacy project, I've been looking at how students check whether a news story is true.
B|And what did you find?
A|It seems that most students tend to trust a story if several friends have shared it. More than seventy per cent said they rarely look for the original source.
B|That's higher than I'd have guessed. Though to be fair, we only surveyed first-year students, so it may not apply to the whole university.
A|I should definitely say that in the limitations section.
B|Journalism students were sceptical about headlines, but not about photographs. They assume a photo can't be edited.
A|Perhaps we should add a short quiz showing edited images. The final draft is due on the twenty-second, not the twenty-ninth.
DIALOGUE

make_dialogue udo_c1_u28_dialogue <<'DIALOGUE'
A|There are currently around seven thousand languages in the world.
B|And researchers estimate that nearly half may disappear by the end of this century.
A|Economic pressure, urbanisation and the weakening of intergenerational transmission are major factors.
B|Yet language revival is possible. Welsh has gained speakers through schools, broadcasting and public services.
A|The preservation of a language requires not only documentation but also opportunities to use it in daily life.
DIALOGUE

make_dialogue udo_c1_u29_dialogue <<'DIALOGUE'
A|The proposal is promising, but the sample size needs to be increased before the ethics committee can approve it.
B|Participants must give informed consent, and the control group should receive the standard treatment rather than a placebo if withholding treatment could cause harm.
A|Moreover, the methodology should be reviewed by an independent panel.
B|In sum, the project may proceed once these safeguards have been added.
DIALOGUE

make_dialogue udo_c1_u30_dialogue <<'DIALOGUE'
A|Welcome to the council chamber. Visitors may attend public meetings on Tuesdays and Thursdays from ten until twelve.
A|Groups of more than fifteen people must book at least one week in advance.
A|All meetings are filmed, because the council believes that transparency builds trust.
A|Written questions must be submitted at least seven days before the meeting, and recordings remain available online for ninety days.
DIALOGUE

make_dialogue udo_c1_achievement_garden <<'DIALOGUE'
A|Right, let's look at your proposal for the community garden. Ravi, you were worried about the cost.
B|Yes. Renting the land alone would be expensive, and I doubt that the project could survive on donations.
C|I'm not so sure. The city council offers a grant that could cover most of the costs, as long as the application is submitted before the ninth of March.
B|That's fair, Maya. I hadn't realised the grant was still open.
A|I'd suggest running a small pilot first, perhaps on a single plot, so that you can test local interest before asking for large sums of money.
B|That makes sense. So the pilot would run for three months.
A|Three or four, I'd say. And please remember the written report is due on the twenty-first, not the twenty-eighth.
C|Do we need to include a budget table?
A|Yes, on a separate page at the end, and keep it to one side of paper.
DIALOGUE

make_dialogue udo_c1_achievement_tax <<'DIALOGUE'
A|Today we turn to a question that puzzles economists: why do most people pay their taxes honestly, even when the chances of being caught are low?
A|The traditional answer is deterrence. Fines and inspections, it is argued, discourage cheating. But studies suggest that deterrence explains only part of the picture.
A|Compliance is consistently higher in countries where citizens believe that taxes are spent wisely on public services, and lower where they suspect corruption.
A|In one experiment, researchers sent letters to thousands of taxpayers. Some letters threatened penalties; others reminded people that taxes pay for schools and hospitals.
A|Surprisingly, the second type produced more payments in the following months.
A|It would be wrong to conclude that penalties are useless. What the evidence shows is that trust and enforcement work together.
A|A government that wants high compliance should therefore invest not only in inspectors but also in transparency.
DIALOGUE

echo "udo-audio: generated six C1 unit dialogues and two C1 achievement listening audios"
