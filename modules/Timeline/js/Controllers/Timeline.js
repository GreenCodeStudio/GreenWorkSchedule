import {FormManager} from "../../../Core/js/form";
import {Ajax} from "../../../Core/js/ajax";
import {pageManager} from "../../../Core/js/pageManager";
import {DatasourceAjax} from "../../../Core/js/datasourceAjax";
import {TableManager} from "../../../Core/js/table";
import {modal} from "../../../Core/js/modal";
import {ObjectsList} from "../../../Core/js/ObjectsList/objectsList";
import {t as TCommonBase} from "../../../CommonBase/i18n.xml";
import {TaskNotification} from "../../../Notifications/js/TaskNotification";
import {ListRenderer} from "../../../Core/js/utils/listRenderer";
import {create} from "fast-creator";

export class index {
    data = {};
    loadingStart = null;
    loadingEnd = null;

    constructor(page, data) {
        this.page = page;
        this.start = new Date(new Date() - 1000 * 60 * 60 * 24);
        this.end = new Date(new Date() + 1000 * 60 * 60 * 24);
        this.bodyList = new ListRenderer(
            this.page.querySelector('.timelineBody'),
            (u) => {
                console.log('Object.values(this.data.workScheduleItems ?? {})',Object.values(this.data.workScheduleItems ?? {}))
              return   create(
                    'div',
                    {},
                    create('.title', {text: u.name + ' ' + u.surname})
                    ,
                    ...Object.values(this.data.workScheduleItems ?? {}).filter(x=>x.user_id==u.id).map(x => create('div.workScheduleItem', {
                             style: {
                                '--position': (new Date(x.start) - this.start) / (this.end - this.start),
                                '--width': (new Date(x.end) - new Date(x.start)) / (this.end - this.start)
                            }
                        }
                    ))
                )
            }
        );
        this.headerListDates = new ListRenderer(this.page.querySelector('.timelineHeaderDates'), (d) => create('div', {
            text: d.text,
            styles: {'--position': (d.date - this.start) / (this.end - this.start)}
        }))
        this.headerListTimes = new ListRenderer(this.page.querySelector('.timelineHeaderTimes'), (d) => create('div', {
            text: d.text,
            styles: {'--position': (d.date - this.start) / (this.end - this.start)}
        }))
        this.load();
        this.page.querySelectorAll('.timelineHeaderTimes, .timelineHeaderDates').forEach(x => {
            x.addEventListener('pointerdown', (e) => this.headerPointerDown(e));
            x.addEventListener('wheel', (e) => {
                e.preventDefault();
                const multiplier = Math.pow(2, e.deltaY / 1000);
                const center = this.start.getTime() + (this.end.getTime() - this.start.getTime()) * (e.offsetX / x.clientWidth);
                this.start = new Date(center + (this.start.getTime() - center) * multiplier);
                this.end = new Date(center + (this.end.getTime() - center) * multiplier);
                this.draw();
            });
        });
        addEventListener('resize', () => this.draw());
    }

    async load() {
        let needLoadStart = this.start;
        let needLoadEnd = this.end;
        const loaded = await Ajax.Timeline.get(needLoadStart.toISOString(), needLoadEnd.toISOString());
        for (const type in loaded) {
            if (!this.data[type]) {
                this.data[type] = {};
            }
            for (const key in loaded[type]) {
                this.data[type][key] = loaded[type][key];
            }
        }
        this.draw();
    }

    draw() {
        this.bodyList.list = Object.values(this.data.users ?? {}).sort((a, b) => a.surname.localeCompare(b.surname) || a.name.localeCompare(b.name));
        this.bodyList.render();
        this.headerListDates.list = this.getDates();
        this.headerListDates.render();
        this.headerListTimes.list = this.getTimes();
        this.headerListTimes.render();
    }

    getDates() {
        const ret = [];
        const step = 1000 * 3600 * 24;
        for (let x = Math.floor(this.start / step) * step; x < this.end; x += step) {
            ret.push({date: new Date(x), text: new Date(x).toLocaleDateString()});
        }
        return ret;
    }

    getTimes() {
        const ret = [];
        const wantedStep = (this.end - this.start) / (this.page.querySelector('.timelineHeaderTimes').clientWidth / 100);
        const availableSteps = [12 * 3600 * 1000, 6 * 3600 * 1000, 3 * 3600 * 1000, 3600 * 1000, 30 * 60 * 1000, 15 * 60 * 1000, 5 * 60 * 1000, 60 * 1000];
        let step = availableSteps.filter(x => x > wantedStep).pop() ?? availableSteps[availableSteps.length - 1];

        for (let x = Math.floor(this.start / step) * step; x < this.end; x += step) {
            ret.push({date: new Date(x), text: new Date(x).toLocaleTimeString()});
        }
        return ret;
    }

    headerPointerDown() {
        if (!this.pointerMoveHandler) {
            this.pointerMoveHandler = (e) => {
                const diff = (this.end - this.start) * e.movementX / this.page.querySelector('.timelineHeaderTimes').clientWidth;
                this.start = new Date(this.start - diff);
                this.end = new Date(this.end - diff);
                this.draw();
            }
            this.pointerUpHandler = (e) => {
                removeEventListener('pointermove', this.pointerMoveHandler);
                removeEventListener('pointerup', this.pointerUpHandler);
                delete this.pointerMoveHandler;
                delete this.pointerUpHandler;
            }
            addEventListener('pointermove', this.pointerMoveHandler);
            addEventListener('pointerup', this.pointerUpHandler);
        }
    }
}
