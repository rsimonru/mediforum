window.dropdown_autocomplete = (query, init_values, type) => {
	return {
		autoID: '',
		options: [],
		selected: [],
		ivalues: [],
		show: false,
		search: '',
		open() {
			this.show = true;
			this.$nextTick(() => document.getElementById('search_' + this.element_id).focus());
		},
		close() {
			this.show = false;
			this.search = '';
		},
		isOpen() {
			//this.$nextTick(() => this.$refs.searchInput.focus());
			//this.$nextTick(() => document.getElementById('search_' + this.element_id).focus());
			return this.show === true;
		},
		select(index, event, option) {
			if (type == 'single') {
				this.selected = [];
				this.selected.push({
					value: option.value,
					text: option.text,
				});
			}
			if (type == 'multiple') {
				var index_exists = -1;
				this.selected.findIndex(function (os, index) {
					if (os.value == option.value) {
						index_exists = index
					}
				});
				if (index_exists == -1) {
					// Si no existe en el array lo añadimos.
					this.selected.push({
						text: option.text,
						value: option.value,
					});
				}
			}
			this.close()
			this.$nextTick(() => this.autoID.dispatchEvent(new Event('input')));
		},
		remove(option) {
			var iselect = -1;
			this.selected.findIndex(function (os, index) {
				if (os.value == option.value) {
					iselect = index
				}
			});

			if (type == "single") {
				this.selected = [];
			}
			if (type == "multiple") {
				this.selected.splice(iselect, 1);
			}

			this.$nextTick(() => this.autoID.dispatchEvent(new Event('input')));
		},
		loadOptions(element_id) {
			Livewire.hook('message.processed', (m, component) => {
				if (m.updateQueue[0].method == 'deleteFilter') {
					this.selected = [];
				}
			});
			this.autoID = document.getElementById(element_id);
			this.element_id = element_id;
			// Cargamos los valores por defecto si los trae
			if (init_values.length > 0) {
				this.ivalues = JSON.parse(init_values);
				// Cargamos los valores por defecto si los trae
				if (this.ivalues.length > 0) {
					this.ivalues.map((option, index) => {
						// this.selected.push(option.value);
						this.selected.push({
							value: option.value,
							text: option.text,
						});
					});
				}
			}
			//
			// Aplicamos la búsqueda al introducir valores en el input
			this.$watch('search', (search) => {
				if (search.length > 2) {
					let data_origin = fetch('/autocomplete', {
						method: 'POST',
						headers: {
							'Content-Type': 'application/json'
						},
						body: JSON.stringify({
							"vcQuery": query,
							"vcSearch": search
						})
					})
						.then(response => response.json())
						.then((data) => {
							this.options = data;
						});
				} else {
					this.options = [];
				}
			});
			//
		},
		selectedValues() {
			return this.selected.map((option, index) => {
				return option.value;
			});
		}
	}
}

window.dropdown_select = (type) => {
	return {
		selectID: '',
        element_id: '',
		options: [],
		selected: [],
		show: false,
		search: '',
        optionsLength: 0,
		open() {
			this.show = true;
		},
		close() {
			this.show = false;
			this.search = '';
		},
        toggleOptions() {
			this.show = !this.show;
            this.search = (this.show === false) ? '' : this.search;
		},
		isOpen() {
            if (document.getElementById('search_'+this.element_id)) {
                this.$nextTick(() => document.getElementById('search_'+this.element_id).focus());
            }
			return this.show === true
		},
		select(index) {
            let option = this.options[index];
			if (type == "single") {
				this.selected = [];
				for (let a = 0; a < this.selectID.options.length; a++) {
					this.selectID.options[a].selected = false;
					this.selectID.options[a].removeAttribute('selected');
				}
				for (let i = 0; i < this.options.length; i++) {
					this.options[i].selected = false;
				}
				this.selected.push({
					value: option.value,
					text: option.text,
				});
				this.options[index].selected = true;
				this.selectID.options[index].selected = true;
				this.selectID.querySelector('option[value="' + this.options[index].value + '"]').setAttribute('selected', "")
				this.close();
			}
			if (type == "multi") {
				var ioptions = this.options.findIndex(arr => arr.value.includes(option.value));
				var iselect = this.selected.findIndex(arr => arr.value.includes(option.value));

				if (this.options[ioptions].selected === false) {
					this.options[ioptions].selected = true;
					this.selectID.options[this.options[ioptions].index].selected = true;
					this.selectID.querySelector('option[value="' + option.value + '"]').setAttribute('selected', "")
				} else {
					this.options[ioptions].selected = false
					this.selectID.options[this.options[ioptions].index].selected = false;
					this.selectID.querySelector('option[value="' + option.value + '"]').removeAttribute('selected');
				}
				if (iselect == -1) {
					this.selected.push({
						value: option.value,
						text: option.text,
					});
				} else {
					this.selected.splice(iselect, 1);
				}
			}

			this.$nextTick(() => this.selectID.dispatchEvent(new Event('change')));
		},
		remove(option) {
			var ioptions = this.options.findIndex(arr => arr.value.includes(option.value));
			var iselect = this.selected.findIndex(arr => arr.value.includes(option.value));
			this.selected.splice(iselect, 1);
			this.options[ioptions].selected = false;
			this.selectID.options[this.options[ioptions].index].selected = false;
			this.selectID.querySelector('option[value="' + option.value + '"]').removeAttribute('selected');
			this.$nextTick(() => this.selectID.dispatchEvent(new Event('change')));
		},
		loadOptions(element_id) {
			Livewire.hook('message.processed', (m, component) => {
				if (m.updateQueue[0].method == 'deleteFilter') {
					this.selected = [];
					for (let i = 0; i < this.options.length; i++) {
						this.options[i].selected = false;
					}
				}
			})

			this.selectID = document.getElementById(element_id);
            this.element_id = element_id;
			let options = this.selectID.options;
			for (let i = 0; i < options.length; i++) {
				// this.options es el desplegable
				// this.selected son los tags del input
				this.options.push({
					value: options[i].value,
					text: options[i].innerText,
					selected: options[i].selected ? true : false,
					index: i
				});
                if (options[i].selected && i>0) {
					// this.selected.push(i)
					this.selected.push({
						value: options[i].value,
						text: options[i].innerText,
						index: i
					})
				}
			};
			let resetOptions = this.options;
            this.optionsLength = options.length;

            if (this.optionsLength > 10) {
                this.$watch('search', (value) => {
                    this.options = resetOptions.filter(function (e) {
                        return e.text
                            .toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "")
                            .includes(value.toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, ""));
                    });
                });
            }
            //this.$nextTick(() => this.selectID.dispatchEvent(new Event('change')));

		},
		selectedValues() {
			return this.selected.map((option) => {
				return option.value;
			})
		}
	}
}

window.emt_dropdown = (init_values, field) => {
    return {
        data: null,
        query: init_values.query,
        options: [],
        options_selected: [],
        options_total: [],
        focusedOptionIndex: null,
        emptyOptionsMessage: init_values.emptyOptionsMessage,
        value: field,
        placeholder: init_values.placeholder,
        open: false,
        search: null,
        multiple: init_values.multiple,
        parameters: init_values.parameters,
        total_records: 0,
        count: 0,
        local: false,
        position: 'b',
        init() {
            this.$nextTick(() => {
                const a = document.getElementById('hola');
                var el = a.offsetTop + a.scrollHeight
            });
            if (!this.multiple) {
                if (this.value != null) {
                    var init_value = this.value.toString();
                    this.value = init_value.split(' ');
                } else {
                    this.value = [];
                }
            }
            this.getRecords('', true);
            // this.$watch('options_selected', ((value) => {
            //     this.value = this.options_selected.map((element, index) => {
            //         return (element.value)
            //     })
            //     this.options_selected.sort((a, b) => (a.text > b.text) ? 1 : -1);
            //     if (!this.multiple) {
            //         this.value = this.value[0];
            //     }
            // }));
            this.$watch('value', ((value) => {
                this.setOptionsSelected();
            }));
            this.$watch('search', ((value) => {
                if (this.local) {
                    this.options = this.data.filter(function(e) {
                        return e.text
                            .toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, "")
                            .includes(value.toLowerCase().normalize("NFD").replace(/[\u0300-\u036f]/g, ""));
                    });

                } else {
                    this.getRecords(value);
                    this.options = this.data.sort((a, b) => (a.text > b.text) ? 1 : -1);
                }
            }));
        },
        closeListbox() {
            this.open = false
            this.focusedOptionIndex = null
            this.search = ''
        },
        isOpen() {
            this.$nextTick(() => {
                const a = document.getElementById('hola');
                var el = a.offsetTop + a.scrollHeight
                if (innerHeight > el) {
                    this.position = 'b'
                } else {
                    this.position = 't'
                }
            });
            this.open = true;
            this.search = '';
            this.focusedOptionIndex = Object.keys(this.options).indexOf(this.value)
            if (this.focusedOptionIndex < 0) this.focusedOptionIndex = 0
            this.$nextTick(() => {
                this.$refs.search.focus()
                this.$refs.listbox.children[this.focusedOptionIndex].scrollIntoView({
                    block: "nearest"
                })
            })


        },
        focusNextOption: function() {
            if (this.focusedOptionIndex === null) return this.focusedOptionIndex = Object.keys(this.options).length - 1
            if (this.focusedOptionIndex + 1 >= Object.keys(this.options).length) return
            this.focusedOptionIndex++
            this.$refs.listbox.children[this.focusedOptionIndex].scrollIntoView({
                block: "center",
            })
        },
        focusPreviousOption: function() {
            if (this.focusedOptionIndex === null) return this.focusedOptionIndex = 0
            if (this.focusedOptionIndex <= 0) return
            this.focusedOptionIndex--
            this.$refs.listbox.children[this.focusedOptionIndex].scrollIntoView({
                block: "center",
            })
        },
        selectOption(item, index) {
            // if (this.multiple == false) this.options_selected = [];
            // this.options_selected.push(
            //     item
            // );
            this.options.splice(index, 1)
            if (this.multiple == false) {
                this.open = false;
                if (this.options_selected.length==1){
                    this.options.unshift(
                        this.options_selected[0]
                    );
                    this.options.sort((a, b) => (a.text > b.text) ? 1 : -1);
                }
            }

            if (this.multiple == false) {
                this.value = item.value;
            } else {
                this.value.push(item.value);
            }

        },
        removeOptionSelected(item, index) {
            this.options.unshift(
                item
            );
            this.options.sort((a, b) => (a.text > b.text) ? 1 : -1);
            //this.options_selected.splice(index, 1)
            if (this.multiple == false) {
                this.value = null;
            } else {
                this.value = this.value.filter(function(e) {
                    return !(e == item.value);
                });
            }
        },
        setOptionsSelected() {
            if (this.multiple == false) {
                var values = [this.value];
            } else {
                var values = this.value;
            }
            this.options_selected = this.options_total.filter(function(e) {
                return values.includes(e.value);
            });
            this.options_selected.sort((a, b) => (a.text > b.text) ? 1 : -1);
        },
        getRecords(value = '', init = false) {
            const params = {
                query: this.query,
                search: value,
                initOptions: this.value,
                parameter1: (typeof this.parameters.parameter1 !== 'undefined') ? this.parameters.parameter1 : '',
                parameter2: (typeof this.parameters.parameter2 !== 'undefined') ? this.parameters.parameter2 : '',
                parameter3: (typeof this.parameters.parameter3 !== 'undefined') ? this.parameters.parameter3 : '',
                parameter4: (typeof this.parameters.parameter4 !== 'undefined') ? this.parameters.parameter4: '',

            };
            fetch('/autocomplete', {
                    method: "POST",
                    body: new URLSearchParams(params)
                })
                .then(response => response.json())
                .then(data => {
                    if (value == '') {
                        this.data = Object.values(data.records)
                    }
                    this.count = data.count;
                    if (init) {
                        this.total_records = data.total;
                        if (this.total_records == this.count) this.local = true;
                    }
                    this.options = Object.values(data.records).sort((a, b) => (a.text > b.text) ? 1 : -1);
                    var options_selected = Object.values(data.initial_records);
                    if (this.multiple) {
                        this.value = options_selected.map((element, index) => {
                            return (element.value)
                        })
                    } else {
                        this.value = (this.options_selected.length==1) ? options_selected[0].value : null;
                    }
                    this.options_total = this.options.concat(options_selected);
                });
        }
    }
}


window.selectAllData = () => {
    return {
        selectall: false,
        toggleAllCheckboxes(el_name) {
            let event = new Event('change');
            this.selectall = !this.selectall
            let checkboxes = document.querySelectorAll('[id^='+el_name+']');
            [...checkboxes].map((el) => {
                el.checked = this.selectall;
                el.dispatchEvent(event);
            })
        }
    }
}

window.inputNumeric = () => {
    return {
        stringInput: null,
        input: null,
        loadOptions(element_id) {
            let value = document.getElementById('numeric_'+element_id).value;
            this.stringInput = new AutoNumeric('#'+element_id, value, {
                decimalCharacter: ',',
                digitGroupSeparator: '.',
				modifyValueOnWheel: false,
            });
            this.input = document.getElementById('numeric_'+element_id);
        },
        update() {
            this.input.value = this.stringInput.getNumber();
            this.input.dispatchEvent(new Event('input'));
			this.input.dispatchEvent(new Event('change'));
        },
        updateValue() {
            this.stringInput.set(this.input.value);
        }
    }
}
window.input_mask = (type) => {
    return {
        dateMask:null,
        initMask(vcComponent_id) {
            element = document.getElementById(vcComponent_id);
            options = {
                mask: Date,
                pattern: 'd{/}`m{/}`Y',
                format: function (date) {
                    var day = date.getDate();
                    var month = date.getMonth() + 1;
                    var year = date.getFullYear();

                    if (day < 10) day = '0' + day;
                    if (month < 10) month = '0' + month;

                    return [day, month, year].join('/');
                },
                parse: function (str) {
                    var yearMonthDay = str.split('/');
                    var date = new Date(yearMonthDay[2], yearMonthDay[1] - 1, yearMonthDay[0])
                    return date;
                },
                lazy: false,

            };
            this.dateMask = IMask(element, options);
            Livewire.hook('message.processed', (m, component) => {
                this.dateMask = IMask(element, options);
            });
        }
    };
}
