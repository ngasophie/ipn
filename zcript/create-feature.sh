echo "Start!"
while read p; do
    BRANCH="$p-Feature"
    echo "================ Creating $BRANCH ================"
    git checkout master
    git branch -d $BRANCH #delete locally
    git push origin --delete $BRANCH #delete remotely
    git pull origin master
    git checkout -b $BRANCH
    git push origin $BRANCH
done <zcript/tasks.txt
echo "Done!"
