#!/usr/bin/env bash
set -euo pipefail

OUT=/usr/local/share/udo-audio
TMP=$(mktemp -d)
trap 'rm -rf "$TMP"' EXIT
mkdir -p "$OUT"

# Offline synthesis only. These tracks are synthetic practice resources, not
# recordings of native speakers or validated external examination materials.
make_dialogue() {
  local filename="$1" speed="$2" voice_a="$3" voice_b="$4" voice_c="$5"
  local list="$TMP/$filename.txt" n=0 speaker text voice pitch wav silence
  : > "$list"
  while IFS='|' read -r speaker text; do
    [[ -z "$speaker" ]] && continue
    n=$((n + 1))
    case "$speaker" in
      A) voice="$voice_a"; pitch=68 ;;
      B) voice="$voice_b"; pitch=46 ;;
      C) voice="$voice_c"; pitch=58 ;;
      *) echo "Unknown speaker '$speaker' in $filename" >&2; return 1 ;;
    esac
    wav="$TMP/$filename"_"$n.wav"
    espeak-ng -v "$voice" -s "$speed" -p "$pitch" -a 175 -g 3 -w "$wav" "$text"
    printf "file '%s'\n" "$wav" >> "$list"
    silence="$TMP/$filename"_silence_"$n.wav"
    ffmpeg -y -loglevel error -f lavfi -i anullsrc=r=22050:cl=mono -t 0.36 -c:a pcm_s16le "$silence"
    printf "file '%s'\n" "$silence" >> "$list"
  done
  ffmpeg -y -loglevel error -f concat -safe 0 -i "$list" -c:a libmp3lame -b:a 64k -ar 22050 -ac 1 "$OUT/$filename.mp3"
  test -s "$OUT/$filename.mp3"
}

# A1 — Unit 1: registration form.
make_dialogue udo_a1_u01_au02 126 en-gb en-gb-x-rp en-us <<'DIALOGUE'
A|Good morning. What is your first name, please?
B|Good morning. It's Daniel.
A|And your surname?
B|It's Lopez. L-O-P-E-Z.
A|Thank you. And how old are you?
B|I'm twenty-five.
A|What is your phone number?
B|It's five, five, five, one, two, three, four.
A|Great, thank you.
DIALOGUE

# B1 — Unit 13: Listen and Repeat.
make_dialogue udo_b1_u13_au02 148 en-us en-gb en-gb-x-rp <<'DIALOGUE'
A|The deadline for the assignment is next Friday.
DIALOGUE

# B2 — Units 19 and 22: additional practice prompts.
make_dialogue udo_b2_u19_au02 156 en-us en-gb en-gb-x-rp <<'DIALOGUE'
A|The recycling centre closes at six on weekdays.
DIALOGUE
make_dialogue udo_b2_u22_au02 156 en-us en-gb en-gb-x-rp <<'DIALOGUE'
A|Would you mind closing the window? It's getting cold.
DIALOGUE

# C1 — Unit 25 and Unit 30.
make_dialogue udo_c1_u25_au02 160 en-us en-gb en-gb-x-rp <<'DIALOGUE'
A|Today I want to talk about an idea that has shaped urban planning debates in recent years: the so-called fifteen-minute city. The basic principle is simple. Residents should be able to reach most of their daily needs, such as shops, schools, clinics and green space, within fifteen minutes on foot or by bike.
A|Supporters point to three benefits. First, shorter journeys mean fewer car trips and lower emissions. Second, local businesses gain a stable customer base. Third, neighbourhoods become more social, since people spend more time on their own streets.
A|Critics, however, raise a different concern. In older cities, services are already close together, but in sprawling suburbs, building a clinic and a school within every fifteen-minute circle would be extremely expensive.
A|Some also worry that rents in popular areas will rise, which brings us back to the gentrification we discussed last week. For next class, please read the case study on the city of Odrin.
DIALOGUE
make_dialogue udo_c1_u25_au03 160 en-gb en-gb-x-rp en-us <<'DIALOGUE'
A|The new tram timetable will begin on the first Monday of March.
DIALOGUE
make_dialogue udo_c1_u30_au02 160 en-us en-gb en-gb-x-rp <<'DIALOGUE'
A|Excuse me, do you know whether the law library is still open this evening?
DIALOGUE
make_dialogue udo_c1_u30_au03 160 en-gb en-gb-x-rp en-us <<'DIALOGUE'
A|Attention, all students. The Student Advice Service will be closed next Friday for staff training. If you need legal advice about housing or contracts, please book an appointment online before Thursday at five o'clock. Appointments are free, and the service will reopen on Monday morning at nine.
DIALOGUE
make_dialogue udo_c1_u30_au04 160 en-us en-gb en-gb-x-rp <<'DIALOGUE'
A|The court will announce its decision on Thursday morning.
DIALOGUE

# C2 — Units 31–36 and the additional capstone speaking-practice prompt.
make_dialogue udo_c2_u31_au02 165 en-us en-gb en-gb-x-rp <<'DIALOGUE'
A|Let's turn to a question that has occupied philosophers for centuries: when we say a painting is beautiful, are we describing the painting or only expressing our feelings?
A|One tradition, associated with the eighteenth-century thinker David Hume, holds that taste is not arbitrary. Hume argued that the judgement of qualified critics, people with experience and no prejudice, tends to converge over time. The works that survive for centuries, he suggested, do so because they please such judges.
A|Others reply that this is circular. Who counts as qualified? Presumably those whose taste agrees with the established canon. Critics of Hume also point out that the canon itself has been shaped by social power: for most of history, the opinions of women, colonised peoples and working-class audiences were ignored.
A|A third position is more cautious. It accepts that taste varies, yet maintains that we can still give reasons for our judgements and that some reasons are better than others. Saying it is beautiful because it reminds me of my grandmother is a personal reaction, whereas analysing the use of colour or composition invites others to look again. For next session, please read the two short essays on the syllabus.
DIALOGUE
make_dialogue udo_c2_u31_au03 165 en-gb en-us en-gb-x-rp <<'DIALOGUE'
A|Have you read Daniel's review of the Voss exhibition?
B|I skimmed it. He was rather harsh, wasn't he? He called the glass installation derivative.
A|Well, I don't think the problem is originality. What bothered me was how much space it takes up for what it says. But I did think the notebooks section was genuinely moving.
B|Really? I found that part a little sentimental. The captions explain far too much.
A|Fair point, though the curator told me they were added at the funder's request. Anyway, we need to submit our own review by the third of November.
B|Right. And no more than six hundred words.
A|Which means we can't just list everything we saw. Let's each pick one room and argue a case.
DIALOGUE
make_dialogue udo_c2_u32_au02 165 en-us en-gb en-gb-x-rp <<'DIALOGUE'
A|I'm afraid the doctor can't see you until next Thursday. Would that be all right?
DIALOGUE
make_dialogue udo_c2_u32_au03 165 en-gb en-us en-gb-x-rp <<'DIALOGUE'
A|Please remember to drink plenty of water and get some rest.
DIALOGUE
make_dialogue udo_c2_u32_au04 165 en-gb-x-rp en-gb en-us <<'DIALOGUE'
A|Good morning. Today I want to look at loneliness, which researchers increasingly describe as a public health issue.
A|Studies suggest that chronic loneliness may carry a health risk comparable to smoking fifteen cigarettes a day, although we should be cautious, since the figures vary between studies. The prevalence is highest among two groups: people over eighty, and, perhaps surprisingly, young adults between eighteen and twenty-five.
A|What makes the problem hard to tackle is stigma. People tend to feel ashamed of being lonely, so they rarely admit it.
A|Interventions fall into three broad types. First, befriending schemes, where volunteers visit isolated people. Second, social prescribing, whereby a doctor refers a patient to a community activity such as a choir or a gardening group. Third, redesigning neighbourhoods to encourage everyday contact. The evidence is strongest for social prescribing, though it is still limited. For our next session, please read the report on the Brindley pilot project.
DIALOGUE
make_dialogue udo_c2_u33_au02 165 en-gb en-us en-gb-x-rp <<'DIALOGUE'
A|So, the council has finally decided to keep the statue but add a plaque.
B|Oh, brilliant. A plaque. That'll solve everything, won't it?
A|Now, now. At least it acknowledges the other side of the story.
B|Well, I suppose it's better than nothing. But look at the wording: a complex figure of his time. That's rather an elegant way of saying he profited from the slave trade.
A|True, it's a euphemism. Still, the committee had to find language that both groups could accept.
B|And did they? Both groups are unhappy.
A|Which, to be fair, is sometimes the sign of a decent compromise.
B|Ha. Perhaps. Anyway, we should write the article by the end of the month. Four thousand words?
A|Three thousand. The journal's limit is firm.
DIALOGUE
make_dialogue udo_c2_u33_au03 165 en-us en-gb en-gb-x-rp <<'DIALOGUE'
A|Hello. I'm collecting opinions about how people learn about history. First, how did you usually learn about history at school?
DIALOGUE
make_dialogue udo_c2_u34_au02 165 en-gb en-us en-gb-x-rp <<'DIALOGUE'
A|Attention, all students. During the examination period, which begins on Monday the fifth of December, the main library will stay open until midnight on weekdays. On Saturdays and Sundays it will close at six o'clock. Quiet study rooms can be booked online, and each booking is limited to two hours. Please note that food and drink, other than water, are not permitted. If you need assistance, the information desk on the ground floor will be staffed until eight in the evening.
DIALOGUE
make_dialogue udo_c2_u34_au03 165 en-gb en-us en-gb-x-rp <<'DIALOGUE'
A|Hi Elena. I've read your dissertation outline. The thesis is promising: that rote learning still dominates the exam system in your country.
B|Thanks. I'm worried it's too broad, though.
A|A little. I'd narrow it to secondary schools only. Otherwise you'll go off on a tangent.
B|And the survey? I planned about two hundred teachers.
A|That's ambitious. One hundred and fifty would be more realistic, given your timetable. Also, remember that the ethics form must be approved before you contact anyone.
B|When is the deadline for that?
A|The twelfth of January. After that, the committee doesn't meet until February.
B|Understood. I'll aim to submit it by Christmas.
DIALOGUE
make_dialogue udo_c2_u35_au02 165 en-gb en-us en-gb-x-rp <<'DIALOGUE'
A|Coral reefs cover less than one per cent of the ocean floor, yet they support roughly a quarter of all marine species. The main threat is warming water.
A|When temperatures rise by even one or two degrees for several weeks, corals expel the algae that live inside them, and they turn white. This is known as bleaching. Bleached coral is not dead, but it is starving, and if the warm spell continues, it dies.
A|Other pressures include pollution from rivers, overfishing, and damage from tourist boats. Interestingly, local measures matter more than many people assume: reefs in protected areas with good water quality tend to recover faster after bleaching.
A|Researchers are now trialling heat-resistant corals, which are grown in nurseries and transplanted onto damaged reefs. The results so far are encouraging, but it would be naive to treat this as a complete solution, since reducing emissions remains the only way to address the underlying cause. For next week, please read the case study on the Great Barrier Reef.
DIALOGUE
make_dialogue udo_c2_u36_au02 165 en-gb en-us en-gb-x-rp <<'DIALOGUE'
A|Right, we need to decide on the method for our project on commuting and wellbeing. Ben, you wanted a questionnaire.
B|Yes. A quantitative survey would give us numbers we can compare. I'd suggest around three hundred respondents.
C|I'm not sure about three hundred. The department only approves ethics forms for samples we can realistically contact. Also, numbers alone won't tell us why people feel stressed.
B|Fair enough. What about adding a few interviews?
C|That would give us the qualitative side. Maybe twelve interviews.
A|Good. So a mixed-methods design. Dr Hall also warned us about confounding variables, such as income, which might affect both commuting time and wellbeing.
B|We can include income in the questionnaire and control for it.
A|Exactly. And the proposal is due on the fifteenth of March, not the fifth, so we have time to pilot the survey.
DIALOGUE
make_dialogue udo_c2_u36_au03 165 en-us en-gb en-gb-x-rp <<'DIALOGUE'
A|Do you know whether the deadline for the research proposal has been extended?
DIALOGUE
make_dialogue udo_c2_u36_au04 165 en-gb en-us en-gb-x-rp <<'DIALOGUE'
A|Attention, all postgraduate students. Applications for the research scholarship must be submitted online by Friday the eighteenth of November at noon. Late applications will not be considered under any circumstances. Please attach a one-page research summary and two references. An information session will be held on Wednesday at three o'clock in Lecture Theatre B, where previous winners will share their advice.
DIALOGUE
make_dialogue udo_c2_u36_au05 165 en-us en-gb en-gb-x-rp <<'DIALOGUE'
A|The research protocol must be approved before any data are collected.
DIALOGUE
make_dialogue udo_c2_exam_au03 165 en-gb en-us en-gb-x-rp <<'DIALOGUE'
A|The final session will take place in the main hall on Friday afternoon.
DIALOGUE

echo "udo-audio: generated 24 additional A1-C2 practice and capstone audio tracks"
